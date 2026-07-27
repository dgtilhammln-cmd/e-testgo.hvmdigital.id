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
        $tickets = ParticipantTicket::where('organizer_id', auth()->id())
            ->where('recipient_type', 'organizer')
            ->with(['event:id,name,slug', 'sender:id,name,avatar_path', 'messages.sender'])
            ->latest()
            ->paginate(20);

        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id(), 403);
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Percakapan berhasil ditutup.');
    }

    public function reply(Request $request, ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id(), 403);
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

        return back()->with('success', 'Balasan terkirim.');
    }
}
