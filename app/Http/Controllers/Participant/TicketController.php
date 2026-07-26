<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\ParticipantTicket;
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
            ->with(['event:id,name'])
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

        ParticipantTicket::create([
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

        return response()->json(['success' => true, 'redirect' => null]);
    }
}
