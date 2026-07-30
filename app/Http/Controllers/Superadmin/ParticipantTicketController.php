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
        $tickets = ParticipantTicket::where('recipient_type', 'superadmin')
            ->with(['organizer:id,name,avatar_path', 'event:id,name', 'sender:id,name,avatar_path', 'messages.sender'])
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
            'sender_role'     => 'superadmin',
            'body'            => $request->body ?? '',
            'attachment_path' => $attachmentPath,
        ]);

        $ticket->update([
            'reply'      => $request->body ?? '[Lampiran Gambar]',
            'replied_at' => now(),
            'status'     => 'open',
        ]);

        if ($ticket->user_id) {
            $isOrganizer = \App\Models\User::find($ticket->user_id)?->isOrganizer();
            
            \App\Models\UserNotification::create([
                'user_id' => $ticket->user_id,
                'type' => 'info',
                'icon' => 'fas fa-reply',
                'title' => 'Balasan E-TestGo (Developer)',
                'body' => 'Developer membalas tiket bantuan Anda.',
                'action_url' => $isOrganizer ? route('organizer.tickets.index') : route('peserta.tickets.index'),
                'action_label' => 'Lihat Balasan'
            ]);
        }

        return back()->with('success', 'Balasan terkirim.')->with('open_chat', $ticket->id);
    }

    /**
     * Delete a single ticket and all its messages
     */
    public function deleteTicket(ParticipantTicket $ticket)
    {
        $ticket->messages()->delete();
        $ticket->delete();
        return redirect()->route('superadmin.tickets.index')->with('success', 'Tiket berhasil dihapus.');
    }

    /**
     * Delete ALL tickets from organizers (recipient_type = superadmin, sender = organizer)
     */
    public function deleteAllOrganizer()
    {
        $tickets = ParticipantTicket::where('recipient_type', 'superadmin')
            ->whereHas('sender', fn($q) => $q->where('role', 'organizer'))
            ->get();

        foreach ($tickets as $ticket) {
            $ticket->messages()->delete();
            $ticket->delete();
        }

        return redirect()->route('superadmin.tickets.index')->with('success', 'Semua tiket Organizer berhasil dihapus.');
    }

    /**
     * Delete ALL tickets from participants (recipient_type = superadmin, sender = participant)
     */
    public function deleteAllParticipant()
    {
        $tickets = ParticipantTicket::where('recipient_type', 'superadmin')
            ->whereHas('sender', fn($q) => $q->where('role', 'participant'))
            ->get();

        foreach ($tickets as $ticket) {
            $ticket->messages()->delete();
            $ticket->delete();
        }

        return redirect()->route('superadmin.tickets.index')->with('success', 'Semua tiket Peserta berhasil dihapus.');
    }

    /**
     * Delete ALL tickets to superadmin (cleanup everything)
     */
    public function deleteAll()
    {
        $tickets = ParticipantTicket::where('recipient_type', 'superadmin')->get();
        foreach ($tickets as $ticket) {
            $ticket->messages()->delete();
            $ticket->delete();
        }
        return redirect()->route('superadmin.tickets.index')->with('success', 'Semua riwayat chat berhasil dihapus.');
    }
}
