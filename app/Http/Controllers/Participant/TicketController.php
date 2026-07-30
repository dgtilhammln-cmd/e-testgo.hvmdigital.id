<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Show participant's own ticket inbox
     */
    public function index()
    {
        $user = auth()->user();
        $tickets = ParticipantTicket::where('user_id', $user->id)
            ->with(['event:id,name', 'organizer:id,name,avatar_path', 'messages.sender'])
            ->latest()
            ->get();

        return view('peserta.tickets.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'wa_number'      => 'required|string|max:20',
            'needs'          => 'required|string|max:255',
            'message'        => 'required|string',
            'event_id'       => 'required|string',
            'recipient_type' => 'required|in:organizer,superadmin',
        ]);

        $organizer_id = null;
        $event_id = null;
        if ($request->event_id !== 'general') {
            $event = \App\Models\Event::find($request->event_id);
            if ($event) {
                $event_id = $event->id;
                $organizer_id = $event->organizer_id;
            }
        }

        $ticket = ParticipantTicket::create([
            'user_id'        => auth()->id(),
            'name'           => $request->name,
            'wa_number'      => $request->wa_number,
            'needs'          => $request->needs,
            'message'        => $request->message,
            'status'         => 'open',
            'event_id'       => $event_id,
            'organizer_id'   => $organizer_id,
            'recipient_type' => $request->recipient_type,
        ]);

        // Save first message to ticket_messages table
        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'participant',
            'body'        => $request->message,
        ]);

        // Auto-welcome message when sending to developer/superadmin
        if ($request->recipient_type === 'superadmin') {
            TicketMessage::create([
                'ticket_id'   => $ticket->id,
                'sender_id'   => null,
                'sender_role' => 'system',
                'body'        => '✅ Pesan Anda telah diterima oleh Tim E-TestGo (Developer). Tim kami sedang aktif dan akan segera menyelesaikan permasalahan Anda. Mohon tunggu balasan kami.',
            ]);
        }

        if ($ticket->recipient_type === 'organizer' && $ticket->organizer_id) {
            \App\Models\UserNotification::create([
                'user_id' => $ticket->organizer_id,
                'type' => 'info',
                'icon' => 'fas fa-envelope',
                'title' => 'Tiket Baru',
                'body' => 'Ada tiket bantuan baru dari peserta: ' . $ticket->name,
                'action_url' => route('organizer.tickets.index'),
                'action_label' => 'Lihat Tiket'
            ]);
        } elseif ($ticket->recipient_type === 'superadmin') {
            $superadmins = \App\Models\User::where('role', 'superadmin')->get();
            foreach ($superadmins as $admin) {
                \App\Models\UserNotification::create([
                    'user_id' => $admin->id,
                    'type' => 'info',
                    'icon' => 'fas fa-envelope',
                    'title' => 'Tiket Baru',
                    'body' => 'Ada tiket bantuan baru dari peserta: ' . $ticket->name,
                    'action_url' => route('superadmin.tickets.index'),
                    'action_label' => 'Lihat Tiket'
                ]);
            }
        }

        return response()->json(['success' => true, 'redirect' => null]);
    }

    /**
     * Peserta reply back to organizer/superadmin on an existing ticket
     */
    public function reply(Request $request, ParticipantTicket $ticket)
    {
        abort_if($ticket->user_id !== auth()->id(), 403);
        $request->validate([
            'body'       => 'nullable|string|max:3000',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp,bmp|max:10240',
        ], [
            'attachment.image'  => 'File yang dikirim harus berupa gambar.',
            'attachment.mimes'  => 'Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.',
            'attachment.max'    => 'Ukuran gambar terlalu besar. Maksimal 10MB.',
        ]);

        if (!$request->filled('body') && !$request->hasFile('attachment')) {
            return back()->withErrors(['body' => 'Pesan atau lampiran wajib diisi.'])->with('open_chat', $ticket->id);
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $img    = $request->file('attachment');
            $source = imagecreatefromstring(file_get_contents($img->getRealPath()));
            $fname  = 'chat_' . uniqid() . '.webp';
            $dir    = storage_path('app/public/chat_attachments');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            imagewebp($source, $dir . '/' . $fname, 82);
            imagedestroy($source);
            $attachmentPath = 'chat_attachments/' . $fname;
        }

        TicketMessage::create([
            'ticket_id'       => $ticket->id,
            'sender_id'       => auth()->id(),
            'sender_role'     => 'participant',
            'body'            => $request->body ?? '',
            'attachment_path' => $attachmentPath,
        ]);

        // Re-open ticket if it was closed
        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        if ($ticket->recipient_type === 'organizer' && $ticket->organizer_id) {
            \App\Models\UserNotification::create([
                'user_id' => $ticket->organizer_id,
                'type' => 'info',
                'icon' => 'fas fa-reply',
                'title' => 'Balasan Tiket',
                'body' => 'Peserta (' . $ticket->name . ') membalas tiket bantuan.',
                'action_url' => route('organizer.tickets.index'),
                'action_label' => 'Lihat Balasan'
            ]);
        } elseif ($ticket->recipient_type === 'superadmin') {
            $superadmins = \App\Models\User::where('role', 'superadmin')->get();
            foreach ($superadmins as $admin) {
                \App\Models\UserNotification::create([
                    'user_id' => $admin->id,
                    'type' => 'info',
                    'icon' => 'fas fa-reply',
                    'title' => 'Balasan Tiket',
                    'body' => 'Peserta (' . $ticket->name . ') membalas tiket bantuan.',
                    'action_url' => route('superadmin.tickets.index'),
                    'action_label' => 'Lihat Balasan'
                ]);
            }
        }

        return back()->with('success', 'Pesan terkirim.')->with('open_chat', $ticket->id);
    }
}
