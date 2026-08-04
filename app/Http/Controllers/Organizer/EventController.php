<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = $request->user()->events()
            ->withCount('participants', 'rounds', 'questionBanks')
            ->latest()
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->events()->count() >= $user->getMaxEvents()) {
            return redirect()->route('organizer.upgrade')
                ->with('error', 'Anda telah mencapai batas maksimal pembuatan Event untuk paket Anda. Silakan Upgrade.');
        }

        return view('organizer.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'category'            => 'nullable|string|max:100',
            'start_date'          => 'required|date',
            'end_date'            => 'required|date|after_or_equal:start_date',
            'poster_image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'scoring_system'      => 'required|in:qualification,point',
            'bracket_mode'        => 'nullable|in:full,express|required_if:scoring_system,qualification',
            'leaderboard_visible' => 'nullable|boolean',
            'anti_cheat_enabled'  => 'nullable|boolean',
        ]);

        $validated['organizer_id'] = $request->user()->id;

        if ($request->hasFile('poster_image')) {
            $validated['poster_image'] = $request->file('poster_image')->store('events/posters', 'public');
        }

        $user = $request->user();
        if ($user->events()->count() >= $user->getMaxEvents()) {
            return redirect()->route('organizer.upgrade')
                ->with('error', 'Gagal membuat Event. Anda telah mencapai batas maksimal pembuatan Event.');
        }

        $validated['leaderboard_visible'] = $request->boolean('leaderboard_visible', true);

        $isAntiCheat = $request->has('anti_cheat_enabled') && $user->hasAntiCheat();

        $validated['settings'] = [
            'show_score_immediately'   => true,
            'show_answer_review'       => false,
            'essay_review_hours'       => 24,
            'certificate_auto_publish' => true,
            'anti_cheat_enabled'       => $isAntiCheat,
            'leaderboard_mode'         => $request->input('leaderboard_mode', 'accumulative'),
        ];

        $event = Event::create($validated);

        if ($event->isQualificationSystem()) {
            return redirect()->route('organizer.events.bracket.wizard', $event)
                ->with('success', 'Event berhasil dibuat! Silakan setup babak kualifikasi.');
        }

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Event berhasil dibuat!');
    }

    public function show(Event $event)
    {
        $this->authorizeEvent($event);
        $event->load(['rounds', 'participants.user', 'questionBanks.questions']);

        return view('organizer.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorizeEvent($event);
        return view('organizer.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'category'            => 'nullable|string|max:100',
            'start_date'          => 'required|date',
            'end_date'            => 'required|date|after_or_equal:start_date',
            'status'              => 'required|in:draft,published,ongoing,completed,cancelled',
            'poster_image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'scoring_system'      => 'required|in:qualification,point',
            'bracket_mode'        => 'nullable|in:full,express|required_if:scoring_system,qualification',
            'leaderboard_visible' => 'nullable|boolean',
            'anti_cheat_enabled'  => 'nullable|boolean',
        ]);

        if ($request->hasFile('poster_image')) {
            if ($event->poster_image) {
                Storage::disk('public')->delete($event->poster_image);
            }
            $validated['poster_image'] = $request->file('poster_image')->store('events/posters', 'public');
        }

        $validated['leaderboard_visible'] = $request->boolean('leaderboard_visible', true);
        
        $settings = $event->settings ?? [];
        $settings['anti_cheat_enabled'] = $request->has('anti_cheat_enabled') && $request->user()->hasAntiCheat();
        $settings['leaderboard_mode'] = $request->input('leaderboard_mode', 'accumulative');
        $validated['settings'] = $settings;

        $event->update($validated);

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);

        DB::transaction(function () use ($event) {
            // Load all participants and their user IDs
            $participants = Participant::where('event_id', $event->id)->get();
            $userIds = $participants->pluck('user_id')->filter()->unique()->toArray();

            // Delete avatars and ID cards for these users
            if (!empty($userIds)) {
                $userFiles = User::whereIn('id', $userIds)->where('role', 'participant')
                    ->get(['avatar_path', 'id_card_bg_path']);
                $filesToDelete = [];
                foreach ($userFiles as $uf) {
                    if ($uf->avatar_path) $filesToDelete[] = $uf->avatar_path;
                    if ($uf->id_card_bg_path) $filesToDelete[] = $uf->id_card_bg_path;
                }
                if (!empty($filesToDelete)) Storage::disk('public')->delete($filesToDelete);
            }

            // Delete exam sessions for these participants
            $participantIds = $participants->pluck('id')->toArray();
            if (!empty($participantIds)) {
                \App\Models\ExamSession::whereIn('participant_id', $participantIds)->forceDelete();
            }

            // Delete rounds + questions associated with this event
            $roundIds = $event->rounds()->pluck('id')->toArray();
            if (!empty($roundIds)) {
                // Delete question images
                $qImages = DB::table('questions')->whereIn('round_id', $roundIds)->whereNotNull('content_image_url')->pluck('content_image_url')->toArray();
                if (!empty($qImages)) Storage::disk('public')->delete($qImages);

                DB::table('questions')->whereIn('round_id', $roundIds)->delete();
                DB::table('participant_round')->whereIn('round_id', $roundIds)->delete();
                \App\Models\ExamSession::whereIn('round_id', $roundIds)->forceDelete();
                \App\Models\Round::whereIn('id', $roundIds)->forceDelete();
            }

            // Delete question banks and their questions
            $bankIds = $event->questionBanks()->pluck('id')->toArray();
            if (!empty($bankIds)) {
                $qImagesBank = DB::table('questions')->whereIn('question_bank_id', $bankIds)->whereNotNull('content_image_url')->pluck('content_image_url')->toArray();
                if (!empty($qImagesBank)) Storage::disk('public')->delete($qImagesBank);

                DB::table('questions')->whereIn('question_bank_id', $bankIds)->delete();
                \App\Models\QuestionBank::whereIn('id', $bankIds)->forceDelete();
            }

            // Delete certificates and their files
            $certs = \App\Models\Certificate::where('event_id', $event->id)->get();
            $certFiles = [];
            foreach($certs as $c) {
                if ($c->background_image) $certFiles[] = $c->background_image;
            }
            if (!empty($certFiles)) Storage::disk('public')->delete($certFiles);
            \App\Models\Certificate::where('event_id', $event->id)->delete();

            // Delete participants (hard delete)
            Participant::where('event_id', $event->id)->forceDelete();

            // Delete participant User accounts
            if (!empty($userIds)) {
                User::whereIn('id', $userIds)->where('role', 'participant')->forceDelete();
            }

            // Delete Import Logs
            \App\Models\ImportLog::where('event_id', $event->id)->delete();

            // Delete Event Poster
            if ($event->poster_image) Storage::disk('public')->delete($event->poster_image);

            // Delete the event completely
            $event->forceDelete();
        });

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event dan semua data terkait (peserta, soal, sesi ujian) berhasil dihapus.');
    }

    private function authorizeEvent(Event $event): void
    {
        if ($event->organizer_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke event ini.');
        }
    }
}
