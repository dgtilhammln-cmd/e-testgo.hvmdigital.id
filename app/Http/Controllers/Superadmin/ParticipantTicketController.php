<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class ParticipantTicketController extends Controller
{
    public function index()
    {
        $tickets = ParticipantTicket::with(['organizer:id,name,avatar_path', 'event:id,name', 'sender:id,name,avatar_path', 'messages.sender'])
            ->latest()
            ->paginate(20);

        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(ParticipantTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Percakapan berhasil ditutup.');
    }

    public function reply(Request $request, ParticipantTicket $ticket)
    {
        $request->validate(['body' => 'required|string|max:3000']);

        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'superadmin',
            'body'        => $request->body,
        ]);

        $ticket->update([
            'reply'      => $request->body,
            'replied_at' => now(),
            'status'     => 'open',
        ]);

        return back()->with('success', 'Balasan terkirim.');
    }
}
