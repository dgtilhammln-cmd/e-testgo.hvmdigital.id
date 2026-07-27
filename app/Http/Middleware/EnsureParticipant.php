<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Participant;

class EnsureParticipant
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->isParticipant()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak.'], 403);
            }
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Check if participant user still has a valid (non-deleted) participant record
        $hasValidEvent = Participant::where('user_id', $user->id)
            ->whereHas('event') // only participants with an existing (non-soft-deleted) event
            ->exists();

        if (!$hasValidEvent) {
            // All events have been deleted - force logout and redirect
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('peserta.login')
                ->withErrors(['participant_id' => 'Akun Anda telah dihapus oleh penyelenggara. Silakan hubungi penyelenggara untuk informasi lebih lanjut.']);
        }

        return $next($request);
    }
}
