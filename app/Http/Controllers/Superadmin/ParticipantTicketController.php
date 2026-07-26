<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
use Illuminate\Http\Request;

class ParticipantTicketController extends Controller
{
    public function index()
    {
        $tickets = ParticipantTicket::with(['organizer:id,name', 'event:id,name', 'sender:id,name'])
            ->where('recipient_type', 'superadmin')
            ->orWhereNull('recipient_type')
            ->latest()
            ->paginate(20);

        // Actually show all tickets to superadmin
        $tickets = ParticipantTicket::with(['organizer:id,name', 'event:id,name', 'sender:id,name'])
            ->latest()
            ->paginate(20);

        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(ParticipantTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Tiket kendala berhasil ditutup.');
    }

    public function reply(Request $request, ParticipantTicket $ticket)
    {
        $request->validate(['reply' => 'required|string|max:2000']);

        $ticket->update([
            'reply'      => $request->reply,
            'replied_at' => now(),
            'status'     => 'closed',
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}
