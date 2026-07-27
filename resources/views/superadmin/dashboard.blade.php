@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Dashboard Super Admin')

@section('content')
    @php
        $hour = \Carbon\Carbon::now('Asia/Jakarta')->format('H');
        if ($hour < 11) $greeting = "Selamat Pagi";
        elseif ($hour < 15) $greeting = "Selamat Siang";
        elseif ($hour < 18) $greeting = "Selamat Sore";
        else $greeting = "Selamat Malam";
        
        $user = auth()->user();
    @endphp

    {{-- Greeting Box --}}
    <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 16px; padding: 20px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 16px;">
            @if($user->getAvatarUrl())
                <img src="{{ $user->getAvatarUrl() }}" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(29, 179, 73, 0.3); border: 2px solid #fff;">
            @else
                <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; font-weight: bold; box-shadow: 0 4px 10px rgba(29, 179, 73, 0.3);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 style="font-size: 18px; font-weight: 800; color: var(--color-text-primary); margin: 0 0 4px 0; letter-spacing: -0.3px;">{{ $greeting }}, {{ explode(' ', $user->name)[0] }}!</h2>
                <div style="font-size: 12px; color: var(--color-text-secondary); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span style="display:flex;align-items:center;gap:4px;"><i class="fas fa-id-badge" style="color:var(--color-primary);"></i> Akun Super Admin</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Banner Slider --}}
    @php
        $banners = \App\Models\PartnerLogo::where('is_active', true)->orderBy('order', 'asc')->limit(5)->get();
    @endphp
    @if($banners->count() > 0)
    <div style="position:relative; width:100%; border-radius:16px; overflow:hidden; margin-bottom:24px; aspect-ratio:16/9; box-shadow:0 4px 12px rgba(0,0,0,0.05); background:#f1f5f9;" id="banner-container">
        <div id="banner-skeleton" style="position:absolute;inset:0;background:linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);background-size:200% 100%;animation:skeletonLoading 1.5s infinite;z-index:1;"></div>
        
        <div id="banner-slider" style="display:flex;width:100%;height:100%;transition:transform 0.5s ease-in-out;opacity:0;">
            @foreach($banners as $banner)
                <div style="min-width:100%;height:100%;">
                    @if($banner->url)
                    <a href="{{ $banner->url }}" target="_blank" style="display:block;width:100%;height:100%;">
                        <img src="{{ asset('storage/' . $banner->image_path) }}" style="width:100%;height:100%;object-fit:cover;" onload="checkBannersLoaded()" onerror="checkBannersLoaded()" />
                    </a>
                    @else
                    <img src="{{ asset('storage/' . $banner->image_path) }}" style="width:100%;height:100%;object-fit:cover;" onload="checkBannersLoaded()" onerror="checkBannersLoaded()" />
                    @endif
                </div>
            @endforeach
        </div>

        @if($banners->count() > 1)
        <div style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:2;">
            @foreach($banners as $i => $banner)
            <div class="banner-dot {{ $i==0 ? 'active' : '' }}" style="width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.5);transition:.3s;" data-idx="{{ $i }}"></div>
            @endforeach
        </div>
        @endif
    </div>

    <style>
        @keyframes skeletonLoading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .banner-dot.active { background: #fff !important; transform: scale(1.3); }
        @media(min-width: 769px) {
            #banner-container { max-height: 250px; aspect-ratio: auto; }
        }
    </style>
    <script>
        let loadedCount = 0;
        const totalBanners = {{ $banners->count() }};
        function checkBannersLoaded() {
            loadedCount++;
            if (loadedCount >= totalBanners) {
                document.getElementById('banner-skeleton').style.display = 'none';
                document.getElementById('banner-slider').style.opacity = '1';
                startSlider();
            }
        }
        
        let currentSlide = 0;
        function startSlider() {
            if (totalBanners <= 1) return;
            setInterval(() => {
                currentSlide = (currentSlide + 1) % totalBanners;
                document.getElementById('banner-slider').style.transform = `translateX(-${currentSlide * 100}%)`;
                document.querySelectorAll('.banner-dot').forEach((dot, idx) => {
                    dot.classList.toggle('active', idx === currentSlide);
                });
            }, 5000);
        }
    </script>
    @endif
<div class="grid grid-3 mb-6">
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\User::where('role', 'organizer')->count() }}</span>
        <span class="stat-label">Total Penyelenggara</span>
        <i class="fas fa-users-cog" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\Event::count() }}</span>
        <span class="stat-label">Total Event Aktif</span>
        <i class="fas fa-calendar-alt" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\User::where('role', 'participant')->count() }}</span>
        <span class="stat-label">Total Peserta</span>
        <i class="fas fa-users" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tools" style="color:var(--color-primary);margin-right:8px;"></i> Quick Actions</h3>
    </div>
    <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <a href="{{ route('superadmin.web-settings.hero') }}" class="btn btn-primary">Edit Teks Hero</a>
        <a href="{{ route('superadmin.web-settings.logos') }}" class="btn btn-default">Kelola Logo</a>
        <a href="{{ route('superadmin.web-settings.footer') }}" class="btn btn-default">Edit Footer</a>
    </div>
</div>
@endsection
