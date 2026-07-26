<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ParticipantTicketController extends Controller
{
    public function index()
    {
        $tickets = \App\Models\ParticipantTicket::with(['organizer', 'event'])->latest()->paginate(20);
        return view('organizer.tickets.index', compact('tickets'));
    }

    public function close(\App\Models\ParticipantTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Tiket kendala berhasil ditutup.');
    }
}
