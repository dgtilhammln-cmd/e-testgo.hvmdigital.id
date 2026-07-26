<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showOrganizerRegister()
    {
        return view('auth.register-organizer');
    }

    public function registerOrganizer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'institution_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'institution_name' => $request->institution_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'organizer',
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('organizer.dashboard')->with('success', 'Akun Penyelenggara berhasil dibuat! Anda sekarang bisa membuat Event.');
    }
}
