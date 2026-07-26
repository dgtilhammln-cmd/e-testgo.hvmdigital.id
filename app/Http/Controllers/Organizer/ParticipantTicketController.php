<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
use Illuminate\Http\Request;

class ParticipantTicketController extends Controller
{
    public function index()
    {
        $tickets = ParticipantTicket::where('organizer_id', auth()->id())
            ->with(['event:id,name,slug', 'sender:id,name'])
            ->latest()
            ->paginate(20);

        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id(), 403);
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Tiket kendala berhasil ditutup.');
    }

    public function reply(Request $request, ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id(), 403);
        $request->validate(['reply' => 'required|string|max:2000']);

        $ticket->update([
            'reply'      => $request->reply,
            'replied_at' => now(),
            'status'     => 'closed',
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}
