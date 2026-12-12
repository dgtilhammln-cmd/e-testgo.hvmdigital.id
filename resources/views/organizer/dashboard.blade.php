@extends('layouts.app')

@section('title', 'Dashboard - Organizer')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $hour = \Carbon\Carbon::now('Asia/Jakarta')->format('H');
        if ($hour < 11)
            $greeting = "Selamat Pagi";
        elseif ($hour < 15)
            $greeting = "Selamat Siang";
        elseif ($hour < 18)
            $greeting = "Selamat Sore";
        else
            $greeting = "Selamat Malam";

        $user = auth()->user();
        $expires = $user->subscription_expires_at;
        $expiresText = $expires ? $expires->format('d M Y') : 'Selamanya';
    @endphp

    {{-- CSS --}}
    <style>
        .dash-layout { display:grid; grid-template-columns: 1fr; gap:16px; margin-bottom:20px; }
        @media(min-width:992px) { .dash-layout { grid-template-columns: 1.4fr 1fr; } }
        .dash-right { display:flex; flex-direction:column; gap:12px; }
        .dash-stats-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; flex:1; }
        .dash-stat-card { background:var(--color-surface); border:1px solid var(--color-border); border-radius:14px; padding:14px 16px; display:flex; flex-direction:column; justify-content:center; box-shadow:0 2px 8px rgba(0,0,0,0.03); min-height:72px; }
        .dash-stat-val { font-size:28px; font-weight:900; line-height:1.1; }
        .dash-stat-lbl { font-size:10px; font-weight:700; color:var(--color-text-tertiary); text-transform:uppercase; letter-spacing:.5px; margin-top:3px; }
        .custom-scroll::-webkit-scrollbar { width:4px; }
        .custom-scroll::-webkit-scrollbar-track { background:transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background:rgba(0,0,0,0.1); border-radius:10px; }
        @media(max-width:991px) {
            .dash-right { display: contents; }
            .dash-greeting-card { order: -1; }
            .dash-banner-wrap { min-height: 0 !important; }
            .dash-banner-img { min-height: 0 !important; height: auto !important; object-fit: contain !important; }
        }
        @media(max-width:600px) { .dash-stats-grid { grid-template-columns:1fr 1fr; } }
    </style>





    @if(auth()->user()->subscription_plan === 'free' || auth()->user()->subscription_plan === 'starter')
        <div style="background: linear-gradient(135deg, var(--color-primary), var(--grad-end)); border-radius: 16px; padding: 16px 20px; color: #fff; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 8px 20px -5px rgba(29, 179, 73, 0.35); flex-wrap: wrap; gap: 12px;">
            <div>
                <h3 style="margin: 0 0 4px 0; font-size: 15px; color: #fff;"><i class="fas fa-crown" style="color: #fef08a; margin-right: 8px;"></i> Tingkatkan Kapasitas Event Anda</h3>
                <p style="margin: 0; font-size: 12px; color: #dcfce7;">Paket <strong>{{ strtoupper(auth()->user()->subscription_plan) }}</strong> — dapatkan <span style="color:#fef08a; font-weight:700;">Anti-Kecurangan</span> & <span style="color:#fef08a; font-weight:700;">Unlimited Peserta</span>.</p>
            </div>
            <a href="{{ route('organizer.upgrade') }}" class="btn" style="background: #fff; color: var(--color-primary); border: none; font-weight: 800; padding: 8px 18px; font-size:13px; box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);">Upgrade Sekarang</a>
        </div>
    @endif

    {{-- Main 2-column layout --}}
    @php
        $banners = \App\Models\PartnerLogo::where('is_active', true)->where('type', 'banner')->orderBy('order', 'asc')->limit(5)->get();
    @endphp
    <div class="dash-layout">
        {{-- LEFT: Banner Slider --}}
        @if($banners->count() > 0)
        <div class="dash-banner-wrap" style="border-radius:16px; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.06); background:#f1f5f9; position:relative; min-height:260px;" id="banner-container">
            <div id="banner-slider" style="display:flex;width:100%;height:100%;transition:transform 0.5s ease-in-out;">
                @foreach($banners as $banner)
                    <div style="min-width:100%;height:100%;">
                        @if($banner->url)
                            <a href="{{ $banner->url }}" target="_blank" style="display:block;width:100%;height:100%;">
                                <img class="dash-banner-img" src="{{ asset('storage/' . $banner->image_path) }}" style="display:block;width:100%;height:100%;min-height:260px;object-fit:cover;object-position:center;" />
                            </a>
                        @else
                            <img class="dash-banner-img" src="{{ asset('storage/' . $banner->image_path) }}" style="display:block;width:100%;height:100%;min-height:260px;object-fit:cover;object-position:center;" />
                        @endif
                    </div>
                @endforeach
            </div>
            @if($banners->count() > 1)
            <div style="position:absolute;bottom:12px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:2;">
                @foreach($banners as $i => $banner)
                    <div class="banner-dot {{ $i == 0 ? 'active' : '' }}" style="width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.4);transition:.3s;cursor:pointer;" data-idx="{{ $i }}"></div>
                @endforeach
            </div>
            @endif
        </div>
        @else
        {{-- No banner: show welcome card full width --}}
        <div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:16px;padding:32px;display:flex;align-items:center;gap:16px;color:#fff;">
            <i class="fas fa-layer-group" style="font-size:40px;opacity:.7;"></i>
            <div>
                <div style="font-size:20px;font-weight:900;">Selamat datang, {{ explode(' ', $user->name)[0] }}!</div>
                <div style="font-size:13px;opacity:.8;margin-top:4px;">Mulai buat event ujian pertama Anda sekarang.</div>
            </div>
        </div>
        @endif

        {{-- RIGHT: Greeting + Changelog + Stats --}}
        <div class="dash-right">
            {{-- Greeting card --}}
            <div class="dash-greeting-card" style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:14px;padding:12px 16px;box-shadow:0 2px 8px rgba(0,0,0,0.03);display:flex;align-items:center;gap:12px;">
                @if($user->getAvatarUrl())
                    <img src="{{ $user->getAvatarUrl() }}" alt="Profile" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #fff;box-shadow:0 4px 10px rgba(29,179,73,0.2);flex-shrink:0;">
                @else
                    <div style="width:40px;height:40px;flex-shrink:0;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;font-weight:bold;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @endif
                <div style="min-width:0;">
                    <div style="font-size:14px;font-weight:800;color:var(--color-text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $greeting }}, {{ explode(' ', $user->name)[0] }}!</div>
                    <div style="font-size:11px;color:var(--color-text-tertiary);margin-top:2px;"><i class="fas fa-id-badge" style="color:var(--color-primary);"></i> {{ ucfirst($user->subscription_plan) }} &nbsp;·&nbsp; <i class="fas fa-clock" style="color:var(--color-primary);"></i> s.d {{ $expiresText }}</div>
                </div>
            </div>

            {{-- Changelog card --}}
            <div style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:14px;padding:12px 16px;box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <i class="fas fa-bullhorn" style="color:var(--color-primary);font-size:11px;"></i>
                    <span style="font-size:10px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:.5px;">Update Terbaru</span>
                    <span style="font-size:10px;font-weight:700;background:linear-gradient(135deg,var(--color-primary),var(--grad-end));color:#fff;padding:1px 8px;border-radius:20px;">{{ \App\Models\WebSetting::get('app_version', 'v1.0.0') }}</span>
                </div>
                <div style="font-size:12px;color:var(--color-text-secondary);line-height:1.6;white-space:pre-wrap;overflow-y:auto;max-height:64px;" class="custom-scroll">{{ \App\Models\WebSetting::get('app_changelog', 'Belum ada info update terbaru.') }}</div>
            </div>

            {{-- Stat cards 2x2 --}}
            <div class="dash-stats-grid">
                <div class="dash-stat-card" id="tour-stats">
                    <span class="dash-stat-val" style="color:var(--color-primary);">{{ $totalEvents }}</span>
                    <span class="dash-stat-lbl">Total Event</span>
                </div>
                <div class="dash-stat-card">
                    <span class="dash-stat-val" style="color:var(--color-primary);">{{ $totalParticipants }}</span>
                    <span class="dash-stat-lbl">Total Peserta</span>
                </div>
                <div class="dash-stat-card">
                    <span class="dash-stat-val" style="color:var(--color-success);">{{ $activeSessions }}</span>
                    <span class="dash-stat-lbl">Sesi Aktif</span>
                </div>
                <div class="dash-stat-card">
                    <span class="dash-stat-val" style="color:var(--color-warning);">{{ $pendingEssays }}</span>
                    <span class="dash-stat-lbl">Esai Belum Dinilai</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Event List --}}
    <div class="card">
        <div class="card-header" style="flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:nowrap;gap:12px;">
            <h3 class="card-title" style="margin:0;">Event Saya</h3>
            <a href="{{ route('organizer.events.create') }}" id="tour-create-event" class="btn btn-primary btn-sm" style="white-space:nowrap;flex-shrink:0;">
                <i class="fas fa-plus"></i> Buat Event
            </a>
        </div>

        @if($events->isEmpty())
            <div class="empty-state">
                <i class="fas fa-calendar-plus"></i>
                <p>Belum ada event. Buat event pertama Anda!</p>
                <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">Buat Event</a>
            </div>
        @else
            <div class="table-wrapper desktop-only">
                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Babak</th>
                            <th>Peserta</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr>
                                <td style="font-weight:800; color:var(--color-text-primary);">{{ $event->name }}</td>
                                <td>{{ $event->rounds_count }}</td>
                                <td>{{ $event->participants_count }}</td>
                                <td style="font-size:11px;">
                                    {{ $event->start_date->format('d M Y') }} —
                                    {{ $event->end_date->format('d M Y') }}
                                </td>
                                <td>
                                    @php
                                        $badges = ['draft' => 'default', 'published' => 'info', 'ongoing' => 'success', 'completed' => 'default', 'cancelled' => 'danger'];
                                    @endphp
                                    <span class="badge badge-{{ $badges[$event->status] ?? 'default' }}">{{ $event->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('organizer.events.show', $event) }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile List View --}}
            <div class="mobile-only">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    @foreach($events as $event)
                        @php $badges = ['draft' => 'default', 'published' => 'info', 'ongoing' => 'success', 'completed' => 'default', 'cancelled' => 'danger']; @endphp
                        <div
                            style="border:1px solid var(--color-border);border-radius:16px;padding:16px;background:var(--color-surface);display:flex;flex-direction:column;gap:12px;box-shadow:0 2px 12px rgba(0,0,0,.02);">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                                <div style="flex:1;padding-right:12px;">
                                    <h4
                                        style="font-size:14px;font-weight:800;color:var(--color-text-primary);margin-bottom:4px;line-height:1.3;">
                                        {{ $event->name }}</h4>
                                    <div style="font-size:11px;font-weight:600;color:var(--color-text-tertiary);"><i
                                            class="fas fa-calendar-alt" style="margin-right:4px;"></i>
                                        {{ $event->start_date->format('d M y') }} - {{ $event->end_date->format('d M y') }}</div>
                                </div>
                                <span class="badge badge-{{ $badges[$event->status] ?? 'default' }}"
                                    style="font-size:10px;">{{ $event->status }}</span>
                            </div>
                            <div
                                style="display:flex;justify-content:space-between;align-items:center;border-top:1px dashed rgba(0,0,0,.08);padding-top:12px;">
                                <div style="display:flex;gap:16px;">
                                    <div style="font-size:12px;font-weight:700;color:var(--color-text-secondary);"><span
                                            style="color:var(--color-primary);">{{ $event->rounds_count }}</span> <span
                                            style="font-weight:500;font-size:11px;">Babak</span></div>
                                    <div style="font-size:12px;font-weight:700;color:var(--color-text-secondary);"><span
                                            style="color:var(--color-primary);">{{ $event->participants_count }}</span> <span
                                            style="font-weight:500;font-size:11px;">Peserta</span></div>
                                </div>
                                <a href="{{ route('organizer.events.show', $event) }}" class="btn btn-secondary"
                                    style="padding:6px 12px;font-size:11px;border-radius:8px;"><i
                                        class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const needsTour = {{ !auth()->user()->has_completed_tour ? 'true' : 'false' }};
            const forceTour = sessionStorage.getItem('force_organizer_tour') === 'true';
            
            if ((needsTour || forceTour) && typeof window.driver !== 'undefined') {
                sessionStorage.removeItem('force_organizer_tour');
                    const driver = window.driver.js.driver;

                    const tour = driver({
                        showProgress: true,
                        doneBtnText: 'Selesai',
                        nextBtnText: 'Lanjut &rarr;',
                        prevBtnText: '&larr; Kembali',
                        progressText: 'Langkah @{{current}} dari @{{total}}',
                        allowClose: true,
                        overlayColor: 'rgba(0, 0, 0, 0.7)',
                        onDestroyStarted: () => {
                            if (!tour.hasNextStep()) {
                                tour.destroy();
                                // Mark as completed in backend
                                fetch('{{ route("organizer.tour.complete") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });
                            } else {
                                Swal.fire({
                                    title: 'Berhenti dari Tour?',
                                    text: 'Anda yakin ingin menghentikan panduan interaktif ini?',
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#1db349',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Ya, Hentikan',
                                    cancelButtonText: 'Batal'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        tour.destroy();
                                        fetch('{{ route("organizer.tour.complete") }}', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                            }
                                        });
                                    }
                                });
                            }
                        },
                        steps: (() => {
                            // Check if bottom nav is actually visible (same breakpoint as CSS: 768px)
                            const mobileNavEl = document.getElementById('mobile-tour-dashboard');
                            const isMobile = mobileNavEl && getComputedStyle(document.querySelector('.bottom-nav')).display !== 'none';

                            if (isMobile) {
                                // Mobile: target BOTTOM NAV items (always visible)
                                return [
                                    { element: '#mobile-tour-dashboard', popover: { title: 'Dashboard', description: 'Halaman utama Anda. Lihat ringkasan statistik dan event aktif.', side: "top", align: 'center' } },
                                    { element: '#mobile-tour-events', popover: { title: 'Event & Babak', description: 'Menu paling penting! Buat event, atur Babak ujian, dan jadwal pendaftaran peserta.', side: "top", align: 'center' } },
                                    { element: '#tour-create-event', popover: { title: 'Buat Event Baru', description: 'Klik tombol ini untuk mulai membuat event. Setelah dibuat, atur Soal dan Peserta di dalamnya.', side: "bottom", align: 'start' } },
                                    { element: '#mobile-tour-statistics', popover: { title: 'Statistik', description: 'Grafik skor dan performa peserta secara detail.', side: "top", align: 'center' } },
                                    { element: '#mobile-tour-leaderboard', popover: { title: 'Klasemen', description: 'Pantau peringkat peserta real-time saat ujian berlangsung.', side: "top", align: 'center' } },
                                    { element: '#mobile-tour-settings', popover: { title: 'Pengaturan', description: 'Ubah logo, nama lembaga, dan profil akun Anda.', side: "top", align: 'center' } }
                                ];
                            } else {
                                // Desktop: target SIDEBAR items
                                return [
                                    { element: '#tour-dashboard', popover: { title: 'Dashboard', description: 'Selamat Datang! Ini adalah pusat komando Anda. Lihat ringkasan statistik dan jumlah event aktif.', side: "right", align: 'start' } },
                                    { element: '#tour-events', popover: { title: 'Event & Babak', description: 'Menu paling penting! Buat event/kompetisi, atur Babak (Penyisihan, Final), dan jadwal pendaftaran.', side: "right", align: 'start' } },
                                    { element: '#tour-create-event', popover: { title: 'Buat Event Baru', description: 'Klik tombol ini untuk mulai membuat event pertama Anda. Setelah itu atur Soal dan Peserta di dalam event.', side: "bottom", align: 'start' } },
                                    { element: '#tour-statistics', popover: { title: 'Statistik', description: 'Lacak skor, persebaran nilai, dan performa peserta dengan grafik interaktif.', side: "right", align: 'start' } },
                                    { element: '#tour-certificates', popover: { title: 'E-Sertifikat', description: 'Import desain E-Sertifikat, tentukan posisi nama otomatis, dan bagikan ke ribuan peserta dalam 1 klik!', side: "right", align: 'start' } },
                                    { element: '#tour-leaderboard', popover: { title: 'Leaderboard', description: 'Pantau klasemen peserta secara real-time saat ujian berlangsung.', side: "right", align: 'start' } },
                                    { element: '#tour-settings', popover: { title: 'Pengaturan Akun', description: 'Ubah Logo, Nama Lembaga, dan profil agar halaman event terlihat profesional.', side: "right", align: 'start' } },
                                    { element: '#tour-tutorial', popover: { title: 'Panduan Penggunaan', description: 'Butuh bantuan? Menu ini berisi video dan teks panduan lengkap penggunaan sistem.', side: "right", align: 'start' } },
                                    { element: '#tour-billing', popover: { title: 'Langganan & Tagihan', description: 'Cek sisa kuota peserta. Upgrade paket kapan saja untuk kuota tak terbatas dan fitur premium!', side: "right", align: 'start' } }
                                ];
                            }
                        })()
                    });

                    // Start tour logic
                    const startTour = () => {
                        setTimeout(() => { tour.drive(); }, 500);
                    };

                    const popup = document.getElementById('incompleteProfilePopup');
                    if (popup) {
                        // If popup exists, wait for it to be hidden
                        const observer = new MutationObserver((mutations) => {
                            mutations.forEach((mutation) => {
                                if (mutation.attributeName === 'style') {
                                    if (popup.style.display === 'none') {
                                        startTour();
                                        observer.disconnect();
                                    }
                                }
                            });
                        });
                        observer.observe(popup, { attributes: true });
                    } else {
                        // No popup, start immediately
                        startTour();
                    }
                }
            });
        </script>
@endsection
