<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    // --- PESERTA ---
    public function showParticipantLogin()
    {
        return view('auth.login-peserta');
    }

    public function loginParticipant(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|string',
            'access_code' => 'required|string',
        ]);

        // Rate Limiting: maks 5 percobaan per IP per menit
        $throttleKey = 'peserta-login:' . Str::lower($request->input('participant_id')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."
            ])->withInput();
        }

        $credentials = [
            'participant_id' => $request->participant_id,
            'password' => $request->access_code,
            'role' => 'participant',
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $user = Auth::user();
            $isFirstLogin = is_null($user->last_login_at);
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Send welcome notification only on first login
            if ($isFirstLogin) {
                UserNotification::send(
                    userId:      $user->id,
                    type:        'info',
                    icon:        'fas fa-hand-wave',
                    title:       '👋 Selamat Bergabung di MTI!',
                    body:        'Akun Anda berhasil diaktifkan. Cek menu Dashboard untuk melihat jadwal babak ujian Anda. Semoga sukses!',
                    actionUrl:   route('peserta.dashboard'),
                    actionLabel: 'Lihat Jadwal Ujian'
                );
            }

            return redirect()->intended(route('peserta.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60); // Decay 60 detik
        return back()->withErrors(['login' => 'ID Peserta atau Kode Akses salah.'])->withInput();
    }

    // --- ADMIN / ORGANIZER ---
    public function showAdminLogin()
    {
        return view('auth.login-admin');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required',
        ]);

        // Rate Limiting: maks 5 percobaan per IP per menit untuk login admin
        $throttleKey = 'admin-login:' . Str::lower($request->input('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."
            ])->withInput();
        }

        // We try to authenticate without strict role first to see if credentials match
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if (!in_array($user->role, ['organizer', 'superadmin'])) {
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);
                return back()->withErrors(['login' => 'Akses ditolak. Anda bukan admin.'])->withInput();
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $request->session()->forget('url.intended');
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            if ($user->role === 'superadmin') {
                return redirect()->route('superadmin.dashboard');
            }
            return redirect()->route('organizer.dashboard');
        }

        RateLimiter::hit($throttleKey, 60); // Decay 60 detik
        return back()->withErrors(['login' => 'Email atau password salah.'])->withInput();
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/app');
    }
}
