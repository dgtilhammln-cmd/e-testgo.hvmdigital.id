<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class ParticipantTicketController extends Controller
{
    public function index()
    {
        $tickets = ParticipantTicket::where(function($query) {
                $query->where('organizer_id', auth()->id())
                      ->where('recipient_type', 'organizer');
            })
            ->orWhere(function($query) {
                $query->where('user_id', auth()->id())
                      ->where('recipient_type', 'superadmin');
            })
            ->with(['event:id,name,slug', 'sender:id,name,avatar_path', 'messages.sender'])
            ->latest()
            ->paginate(20);

        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id() && $ticket->user_id !== auth()->id(), 403);
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Percakapan berhasil ditutup.');
    }

    public function reply(Request $request, ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id() && $ticket->user_id !== auth()->id(), 403);
        $request->validate(['body' => 'required|string|max:3000']);

        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'organizer',
            'body'        => $request->body,
        ]);

        // Mark old single-reply field for backward compat
        $ticket->update([
            'reply'      => $request->body,
            'replied_at' => now(),
            'status'     => 'open',
        ]);

        if ($ticket->user_id) {
            \App\Models\UserNotification::create([
                'user_id' => $ticket->user_id,
                'type' => 'info',
                'icon' => 'fas fa-reply',
                'title' => 'Balasan Penyelenggara',
                'body' => 'Penyelenggara membalas tiket bantuan Anda.',
                'action_url' => route('peserta.tickets.index'),
                'action_label' => 'Lihat Balasan'
            ]);
        }

        return back()->with('success', 'Balasan terkirim.');
    }

    public function storeDeveloperTicket(Request $request)
    {
        $request->validate([
            'needs'   => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $ticket = ParticipantTicket::create([
            'user_id'        => auth()->id(),
            'name'           => auth()->user()->name,
            'wa_number'      => auth()->user()->phone ?? '-',
            'needs'          => $request->needs,
            'message'        => $request->message,
            'status'         => 'open',
            'event_id'       => null,
            'organizer_id'   => null,
            'recipient_type' => 'superadmin',
        ]);

        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'organizer',
            'body'        => $request->message,
        ]);

        // Auto-welcome system message
        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'sender_id'   => null,
            'sender_role' => 'system',
            'body'        => '✅ Pesan Anda telah diterima oleh Tim E-TestGo (Developer). Tim kami sedang aktif dan akan segera menyelesaikan permasalahan Anda. Mohon tunggu balasan kami.',
        ]);

        $superadmins = \App\Models\User::where('role', 'superadmin')->get();
        foreach ($superadmins as $admin) {
            \App\Models\UserNotification::create([
                'user_id' => $admin->id,
                'type' => 'warning',
                'icon' => 'fas fa-bug',
                'title' => 'Tiket Organizer',
                'body' => 'Ada tiket dari Organizer: ' . auth()->user()->name,
                'action_url' => route('superadmin.tickets.index'),
                'action_label' => 'Lihat Tiket'
            ]);
        }

        return response()->json(['success' => true, 'redirect' => null]);
    }
}
