@extends('layouts.app')

@section('title', 'Dashboard — Organizer')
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

    {{-- Top Section: Greeting & App Info --}}
    <div class="dash-top-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px;">

        {{-- LEFT: Greeting --}}
        <div style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:16px;padding:14px 16px;box-shadow:0 4px 12px rgba(0,0,0,0.04);display:flex;align-items:center;gap:12px;">
            @if($user->getAvatarUrl())
                <img src="{{ $user->getAvatarUrl() }}" alt="Profile" style="width:42px;height:42px;border-radius:50%;object-fit:cover;box-shadow:0 4px 10px rgba(29,179,73,0.25);border:2px solid #fff;flex-shrink:0;">
            @else
                <div style="width:42px;height:42px;flex-shrink:0;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));display:flex;align-items:center;justify-content:center;color:#fff;font-size:17px;font-weight:bold;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div style="min-width:0;">
                <div style="font-size:14px;font-weight:800;color:var(--color-text-primary);line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $greeting }}, {{ explode(' ', $user->name)[0] }}!</div>
                <div style="font-size:11px;color:var(--color-text-tertiary);margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <i class="fas fa-id-badge" style="color:var(--color-primary);"></i> {{ ucfirst($user->subscription_plan) }}
                    &nbsp;·&nbsp;
                    <i class="fas fa-clock" style="color:var(--color-primary);"></i> s.d {{ $expiresText }}
                </div>
            </div>
        </div>

        {{-- RIGHT: Changelog --}}
        <div style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:16px;padding:14px 16px;box-shadow:0 4px 12px rgba(0,0,0,0.04);overflow:hidden;display:flex;flex-direction:column;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <i class="fas fa-bullhorn" style="color:var(--color-primary);font-size:12px;flex-shrink:0;"></i>
                <span style="font-size:10px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:0.5px;white-space:nowrap;">Update Terbaru</span>
                <span style="font-size:10px;font-weight:700;background:linear-gradient(135deg,var(--color-primary),var(--grad-end));color:#fff;padding:2px 8px;border-radius:20px;white-space:nowrap;flex-shrink:0;">{{ \App\Models\WebSetting::get('app_version', 'v1.0.0') }}</span>
            </div>
            <div style="font-size:12px;color:var(--color-text-secondary);line-height:1.6;white-space:pre-wrap;overflow-y:auto;max-height:48px;padding-right:4px;" class="custom-scroll">{{ \App\Models\WebSetting::get('app_changelog', 'Belum ada info update terbaru.') }}</div>
        </div>
    </div>

    <style>
        @media(max-width: 600px) {
            .dash-top-grid { grid-template-columns: 1fr !important; }
        }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
    </style>


    <style>
        .dashboard-top-layout {
            display: flex;
            flex-direction: column;
            gap: 24px;
            margin-bottom: 24px;
        }

        .dashboard-banner-col {
            flex: 1;
            min-width: 0;
        }

        .dashboard-stats-col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            align-content: start;
        }

        .dashboard-stats-col .stat-card {
            margin-bottom: 0;
            height: 100%;
        }

        @media(min-width: 992px) {
            .dashboard-top-layout {
                flex-direction: row;
            }

            .dashboard-banner-col {
                flex: 7;
                /* ~60% width */
            }

            .dashboard-stats-col {
                flex: 5;
                /* ~40% width */
            }
        }
    </style>

    @if(auth()->user()->subscription_plan === 'free' || auth()->user()->subscription_plan === 'starter')
        <div
            style="background: linear-gradient(135deg, var(--color-primary), var(--grad-end)); border-radius: 16px; padding: 24px; color: #fff; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 10px 25px -5px rgba(29, 179, 73, 0.4); flex-wrap: wrap; gap: 16px;">
            <div>
                <h3 style="margin: 0 0 8px 0; font-size: 18px; color: #fff;"><i class="fas fa-crown"
                        style="color: #fef08a; margin-right: 8px;"></i> Tingkatkan Kapasitas Event Anda</h3>
                <p style="margin: 0; font-size: 14px; color: #dcfce7; max-width: 600px;">Anda saat ini menggunakan paket
                    <strong>{{ strtoupper(auth()->user()->subscription_plan) }}</strong>. Dapatkan fitur <span
                        style="color:#fef08a; font-weight:700;">Anti-Kecurangan</span> dan <span
                        style="color:#fef08a; font-weight:700;">Unlimited Peserta</span> dengan upgrade paket.</p>
            </div>
            <a href="{{ route('organizer.upgrade') }}" class="btn"
                style="background: #fff; color: var(--color-primary); border: none; font-weight: 800; padding: 10px 20px; box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);">
                Upgrade Sekarang
            </a>
        </div>
    @endif

    <div class="dashboard-top-layout">
        {{-- Banner Slider --}}
        @php
            $banners = \App\Models\PartnerLogo::where('is_active', true)->where('type', 'banner')->orderBy('order', 'asc')->limit(5)->get();
        @endphp
        @if($banners->count() > 0)
            <div class="dashboard-banner-col">
                <div style="position:relative; width:100%; border-radius:16px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.05); background:#f1f5f9;"
                    id="banner-container">
                    <div id="banner-slider" style="display:flex;width:100%;transition:transform 0.5s ease-in-out;">
                        @foreach($banners as $banner)
                            <div style="min-width:100%;">
                                @if($banner->url)
                                    <a href="{{ $banner->url }}" target="_blank" style="display:block;width:100%;">
                                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                                            style="display:block;width:100%;max-height:350px;object-fit:contain;object-position:center;border-radius:16px;" />
                                    </a>
                                @else
                                    <img src="{{ asset('storage/' . $banner->image_path) }}"
                                        style="display:block;width:100%;max-height:350px;object-fit:contain;object-position:center;border-radius:16px;" />
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Dots Indicator --}}
                    @if($banners->count() > 1)
                        <div
                            style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:2;">
                            @foreach($banners as $i => $banner)
                                <div class="banner-dot {{ $i == 0 ? 'active' : '' }}"
                                    style="width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.5);transition:.3s;"
                                    data-idx="{{ $i }}"></div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <style>
                    .banner-dot.active {
                        background: #fff !important;
                        transform: scale(1.3);
                    }
                </style>
                <script>
                    const totalBanners = {{ $banners->count() }};
                    let currentSlide = 0;
                    if (totalBanners > 1) {
                        setInterval(() => {
                            currentSlide = (currentSlide + 1) % totalBanners;
                            document.getElementById('banner-slider').style.transform = `translateX(-${currentSlide * 100}%)`;
                            document.querySelectorAll('.banner-dot').forEach((dot, idx) => {
                                dot.classList.toggle('active', idx === currentSlide);
                            });
                        }, 5000);
                    }
                </script>
            </div>
        @endif

        {{-- Stat Cards --}}
        <div class="dashboard-stats-col"
            style="{{ $banners->count() == 0 ? 'flex:1; grid-template-columns: repeat(4, 1fr);' : '' }}">
            <div class="stat-card">
                <span class="stat-value">{{ $totalEvents }}</span>
                <span class="stat-label">Total Event</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">{{ $totalParticipants }}</span>
                <span class="stat-label">Total Peserta</span>
            </div>
            <div class="stat-card">
                <span class="stat-value" style="color:var(--color-success)">{{ $activeSessions }}</span>
                <span class="stat-label">Sesi Aktif</span>
            </div>
            <div class="stat-card">
                <span class="stat-value" style="color:var(--color-warning)">{{ $pendingEssays }}</span>
                <span class="stat-label">Esai Belum Dinilai</span>
            </div>
        </div>
    </div>

    {{-- Event List --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Event Saya</h3>
            <a href="{{ route('organizer.events.create') }}" id="tour-create-event" class="btn btn-primary btn-sm">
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

    @if(!auth()->user()->has_completed_tour)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof window.driver !== 'undefined') {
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
    @endif
@endsection