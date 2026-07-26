<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('organizer.settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'institution_name' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
            'youtube_tutorial_url' => 'nullable|url',
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'avatar.max' => 'Ukuran foto maksimal 2MB.',
            'avatar.image' => 'File harus berupa gambar.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'youtube_tutorial_url.url' => 'Format URL YouTube tidak valid.'
        ]);

        $data = $request->only(['name', 'phone', 'email', 'institution_name', 'youtube_tutorial_url']);

        if ($request->hasFile('avatar')) {
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $data['is_youtube_tutorial_active'] = $request->has('is_youtube_tutorial_active');
        $data['require_participant_avatar'] = $request->has('require_participant_avatar');

        $user->update($data);

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
