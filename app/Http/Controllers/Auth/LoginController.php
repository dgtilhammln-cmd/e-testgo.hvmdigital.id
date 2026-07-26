<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $credentials = [
            'participant_id' => $request->participant_id,
            'password' => $request->access_code,
            'role' => 'participant',
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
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
                return back()->withErrors(['login' => 'Akses ditolak. Anda bukan admin.'])->withInput();
            }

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

        return back()->withErrors(['login' => 'Email atau password salah.'])->withInput();
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        $user = Auth::user();
        $role = $user ? $user->role : null;
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (in_array($role, ['organizer', 'superadmin'])) {
            return redirect()->route('admin.login');
        }
        
        return redirect()->route('login');
    }
}
