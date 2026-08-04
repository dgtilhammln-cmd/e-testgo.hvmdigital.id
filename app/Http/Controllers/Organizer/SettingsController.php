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

    public function completeTour(Request $request)
    {
        $user = Auth::user();
        $user->update(['has_completed_tour' => true]);
        return response()->json(['success' => true]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'institution_name' => 'required|string|max:255',
            'organizer_type' => 'required|string|in:guru,sekolah,perguruan_tinggi,lembaga,komunitas,perusahaan',
            'pic_name' => 'required|string|max:255',
            'pic_position' => 'required|string|max:255',
            'institution_address' => 'required|string|max:1000',
            'institution_city' => 'required|string|max:255',
            'institution_province' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'id_card_bg' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'password' => 'nullable|string|min:8|confirmed',
            'youtube_tutorial_url' => 'nullable|url',
        ], [
            'institution_name.required' => 'Nama instansi wajib diisi.',
            'organizer_type.required' => 'Kategori penyelenggara wajib dipilih.',
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
            'pic_position.required' => 'Jabatan penanggung jawab wajib diisi.',
            'institution_address.required' => 'Alamat instansi wajib diisi.',
            'institution_city.required' => 'Kota/Kabupaten wajib diisi.',
            'institution_province.required' => 'Provinsi wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'avatar.max' => 'Ukuran foto maksimal 2MB.',
            'avatar.image' => 'File harus berupa gambar.',
            'id_card_bg.image' => 'Background ID Card harus berupa gambar.',
            'id_card_bg.max' => 'Ukuran background ID Card maksimal 3MB.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'youtube_tutorial_url.url' => 'Format URL YouTube tidak valid.'
        ]);

        $data = $request->only(['name', 'phone', 'email', 'institution_name', 'youtube_tutorial_url',
            'organizer_type', 'pic_name', 'pic_position', 'institution_address', 'institution_city', 'institution_province',
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            
            $slug = \Illuminate\Support\Str::slug($user->name, '-');
            $filename = "foto-organizer-{$slug}-" . time() . ".webp";
            $path = "avatars/{$filename}";

            $storagePath = storage_path('app/public/avatars');
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            if ($user->avatar_path && file_exists(storage_path('app/public/' . $user->avatar_path))) {
                unlink(storage_path('app/public/' . $user->avatar_path));
            }

            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->decode($file->getPathname());
            $image->cover(300, 300);
            $encoded = $image->encode(new \Intervention\Image\Encoders\WebpEncoder(85));
            file_put_contents(storage_path('app/public/' . $path), (string) $encoded);

            $data['avatar_path'] = $path;
        }

        if ($request->has('remove_id_card_bg')) {
            if ($user->id_card_bg_path && file_exists(storage_path('app/public/' . $user->id_card_bg_path))) {
                unlink(storage_path('app/public/' . $user->id_card_bg_path));
            }
            $data['id_card_bg_path'] = null;
        }

        if ($request->hasFile('id_card_bg')) {
            $file = $request->file('id_card_bg');
            
            $slug = \Illuminate\Support\Str::slug($user->name, '-');
            $filename = "idcard-bg-{$slug}-" . time() . ".webp";
            $path = "events/{$filename}";

            $storagePath = storage_path('app/public/events');
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            if ($user->id_card_bg_path && file_exists(storage_path('app/public/' . $user->id_card_bg_path))) {
                unlink(storage_path('app/public/' . $user->id_card_bg_path));
            }

            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->decode($file->getPathname());
            
            // Resize to standard ID card dimension (optional, or just save as webp)
            $image->cover(400, 600); // Standard portrait aspect ratio for ID card background
            $encoded = $image->encode(new \Intervention\Image\Encoders\WebpEncoder(85));
            file_put_contents(storage_path('app/public/' . $path), (string) $encoded);

            $data['id_card_bg_path'] = $path;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $data['is_youtube_tutorial_active'] = $request->has('is_youtube_tutorial_active');
        $data['require_participant_avatar'] = $request->has('require_participant_avatar');
        // If "must watch" is checked, skippable is false (0). Otherwise true (1).
        $data['youtube_tutorial_skippable'] = !$request->has('youtube_tutorial_must_watch');

        $user->update($data);

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
