<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Question;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GlobalParticipantsExport;
use App\Exports\GlobalQuestionsExport;

class MasterDataController extends Controller
{
    public function participants(Request $request)
    {
        $query = Participant::with(['user', 'event.organizer']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by Organizer
        if ($request->filled('organizer_id')) {
            $orgId = $request->organizer_id;
            $query->whereHas('event', function($q) use ($orgId) {
                $q->where('organizer_id', $orgId);
            });
        }

        // Export
        if ($request->has('export')) {
            return Excel::download(new GlobalParticipantsExport($query), 'Data_Peserta_Global_' . date('Y-m-d_H-i-s') . '.xlsx');
        }

        $participants = $query->latest()->paginate(20)->withQueryString();
        $organizers = User::where('role', 'organizer')->orderBy('name')->get();

        return view('superadmin.master.participants', compact('participants', 'organizers'));
    }

    public function questions(Request $request)
    {
        $query = Question::with(['questionGroup.event.organizer']);

        // Search
        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        // Filter by Organizer
        if ($request->filled('organizer_id')) {
            $orgId = $request->organizer_id;
            $query->whereHas('questionGroup.event', function($q) use ($orgId) {
                $q->where('organizer_id', $orgId);
            });
        }

        // Filter by Event
        if ($request->filled('event_id')) {
            $eventId = $request->event_id;
            $query->whereHas('questionGroup', function($q) use ($eventId) {
                $q->where('event_id', $eventId);
            });
        }

        // Export
        if ($request->has('export')) {
            return Excel::download(new GlobalQuestionsExport($query), 'Data_Soal_Global_' . date('Y-m-d_H-i-s') . '.xlsx');
        }

        $questions = $query->latest()->paginate(20)->withQueryString();
        $organizers = User::where('role', 'organizer')->orderBy('name')->get();
        $events = Event::orderBy('name')->get();

        return view('superadmin.master.questions', compact('questions', 'organizers', 'events'));
    }
}
