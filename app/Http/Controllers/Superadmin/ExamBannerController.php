<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\LandingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExamBannerController extends Controller
{
    public function index()
    {
        $banners = LandingImage::where('column_position', 'exam')
            ->orderBy('order')
            ->get();
        return view('superadmin.exam-banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'image.required' => 'Pilih file gambar terlebih dahulu.',
            'image.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $file     = $request->file('image');
        $filename = uniqid('exam_banner_') . '.webp';

        if (!Storage::disk('public')->exists('landing/exam')) {
            Storage::disk('public')->makeDirectory('landing/exam');
        }

        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $image   = $manager->decode($file->getPathname());
        $encoded = $image->encodeUsingFileExtension('webp', 80);
        Storage::disk('public')->put('landing/exam/' . $filename, $encoded->toString());

        $maxOrder = LandingImage::where('column_position', 'exam')->max('order') ?? 0;

        LandingImage::create([
            'image_path'      => 'landing/exam/' . $filename,
            'column_position' => 'exam',
            'order'           => $maxOrder + 1,
            'is_active'       => true,
        ]);

        return back()->with('success', 'Banner ujian berhasil ditambahkan!');
    }

    public function destroy(LandingImage $landingImage)
    {
        if ($landingImage->column_position !== 'exam') {
            abort(403);
        }
        Storage::disk('public')->delete($landingImage->image_path);
        $landingImage->delete();
        return back()->with('success', 'Banner berhasil dihapus.');
    }

    public function toggleActive(LandingImage $landingImage)
    {
        if ($landingImage->column_position !== 'exam') {
            abort(403);
        }
        $landingImage->update(['is_active' => !$landingImage->is_active]);
        return back()->with('success', 'Status banner diperbarui.');
    }
}
