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
            'sender_role'     => 'organizer',
            'body'            => $request->body ?? '',
            'attachment_path' => $attachmentPath,
        ]);

        // Mark old single-reply field for backward compat
        $ticket->update([
            'reply'      => $request->body ?? '[Lampiran Gambar]',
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

        return back()->with('success', 'Balasan terkirim.')->with('open_chat', $ticket->id);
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

        return back()->with('success', 'Pesan berhasil dikirim.')->with('open_chat', $ticket->id);
    }

    public function deleteChat(ParticipantTicket $ticket)
    {
        abort_if($ticket->organizer_id !== auth()->id() && $ticket->user_id !== auth()->id(), 403);
        $ticket->delete();
        return back()->with('success', 'Percakapan berhasil dihapus.');
    }

    public function deleteAllChats()
    {
        $userId = auth()->id();
        $tickets = ParticipantTicket::where(function($q) use ($userId) {
            $q->where('organizer_id', $userId)
              ->orWhere('user_id', $userId);
        })->get();

        foreach($tickets as $t) {
            $t->delete();
        }

        return response()->json(['success' => true, 'redirect' => null]);
    }
}
