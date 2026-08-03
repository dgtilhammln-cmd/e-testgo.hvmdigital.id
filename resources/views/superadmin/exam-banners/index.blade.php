@extends('layouts.app')

@section('title', 'Banner Slide Ujian')
@section('page-title', 'Banner Slide Ujian')

@section('content')
<div style="max-width:900px;">

    {{-- Page Header --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;gap:16px;flex-wrap:wrap;">
        <div>
            <h1 style="font-size:22px;font-weight:900;color:var(--color-text-primary);margin-bottom:4px;">Banner Slide Ujian</h1>
            <p style="font-size:13px;color:var(--color-text-tertiary);">Gambar yang ditampilkan di sidebar kiri halaman ujian (khusus desktop)</p>
        </div>
        <span style="font-size:12px;color:var(--color-text-tertiary);background:var(--color-surface-soft);border:1px solid var(--color-border);padding:6px 14px;border-radius:100px;font-weight:700;">
            <i class="fas fa-desktop" style="color:var(--color-primary);margin-right:4px;"></i>Desktop Only
        </span>
    </div>

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:700;">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
    @endif

    {{-- Upload Form --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-upload" style="color:var(--color-primary);"></i> Upload Banner Baru</h3>
        </div>
        <div style="padding:20px;">
            <p style="font-size:13px;color:var(--color-text-secondary);margin-bottom:16px;">
                Rekomendasi ukuran: <strong>300 × 160px</strong> atau rasio <strong>16:9</strong>. Format: JPG, PNG, atau WebP. Maks 5MB.
            </p>
            <form method="POST" action="{{ route('superadmin.exam-banners.store') }}" enctype="multipart/form-data" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                @csrf
                <div style="flex:1;min-width:240px;">
                    <label style="font-size:11px;font-weight:700;color:var(--color-text-secondary);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;">File Gambar *</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required class="form-input" id="examBannerFile" onchange="previewBanner(this)">
                </div>
                <button type="submit" class="btn btn-primary" style="padding:10px 20px;border-radius:12px;font-weight:700;white-space:nowrap;">
                    <i class="fas fa-plus"></i> Tambah Banner
                </button>
            </form>
            {{-- Preview --}}
            <div id="bannerPreviewWrap" style="display:none;margin-top:16px;">
                <p style="font-size:11px;font-weight:700;color:var(--color-text-tertiary);margin-bottom:6px;text-transform:uppercase;">Preview:</p>
                <img id="bannerPreviewImg" src="" alt="Preview" style="max-width:300px;max-height:160px;border-radius:12px;object-fit:cover;border:1px solid var(--color-border);">
            </div>
        </div>
    </div>

    {{-- Banner List --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-images" style="color:var(--color-primary);"></i> Daftar Banner ({{ $banners->count() }})</h3>
        </div>

        @if($banners->isEmpty())
        <div style="padding:60px 20px;text-align:center;">
            <div style="width:64px;height:64px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fas fa-images" style="font-size:26px;color:#16a34a;"></i>
            </div>
            <h3 style="font-size:16px;font-weight:800;color:var(--color-text-primary);margin-bottom:6px;">Belum Ada Banner</h3>
            <p style="font-size:13px;color:var(--color-text-tertiary);">Upload gambar banner pertama Anda di atas.</p>
        </div>
        @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;padding:20px;">
            @foreach($banners as $banner)
            <div style="border-radius:16px;overflow:hidden;border:1px solid var(--color-border);background:var(--color-surface);transition:.2s;position:relative;" onmouseover="this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow=''">
                {{-- Image --}}
                <div style="position:relative;aspect-ratio:16/9;background:#f1f5f9;overflow:hidden;">
                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="Banner {{ $banner->order }}"
                         style="width:100%;height:100%;object-fit:cover;">
                    {{-- Order badge --}}
                    <span style="position:absolute;top:8px;left:8px;background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:800;padding:3px 8px;border-radius:100px;">
                        #{{ $banner->order }}
                    </span>
                    {{-- Active badge --}}
                    <span style="position:absolute;top:8px;right:8px;background:{{ $banner->is_active ? 'rgba(22,163,74,0.9)' : 'rgba(107,114,128,0.9)' }};color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:100px;">
                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                {{-- Actions --}}
                <div style="padding:12px 14px;display:flex;gap:8px;align-items:center;">
                    {{-- Toggle Active --}}
                    <form method="POST" action="{{ route('superadmin.exam-banners.toggle', $banner) }}" style="margin:0;flex:1;">
                        @csrf @method('PATCH')
                        <button type="submit" style="width:100%;padding:7px;border-radius:8px;font-size:11px;font-weight:700;cursor:pointer;transition:.15s;border:1px solid {{ $banner->is_active ? '#fecaca' : '#bbf7d0' }};background:{{ $banner->is_active ? '#fef2f2' : '#f0fdf4' }};color:{{ $banner->is_active ? '#dc2626' : '#16a34a' }};">
                            <i class="fas fa-{{ $banner->is_active ? 'eye-slash' : 'eye' }}"></i>
                            {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    {{-- Delete --}}
                    <form method="POST" action="{{ route('superadmin.exam-banners.destroy', $banner) }}" data-confirm="Hapus banner ini?" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" style="padding:7px 12px;border-radius:8px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;cursor:pointer;font-size:12px;transition:.15s;" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Info Box --}}
    <div style="margin-top:16px;padding:14px 16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;font-size:12px;color:#1d4ed8;font-weight:600;display:flex;align-items:flex-start;gap:10px;">
        <i class="fas fa-info-circle" style="margin-top:1px;flex-shrink:0;"></i>
        <span>Banner ditampilkan di sidebar kiri halaman ujian secara <strong>slideshow otomatis</strong> setiap 3 detik. Banner yang berstatus <strong>Nonaktif</strong> tidak akan tampil di halaman ujian.</span>
    </div>
</div>

<script>
function previewBanner(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('bannerPreviewImg').src = e.target.result;
            document.getElementById('bannerPreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
