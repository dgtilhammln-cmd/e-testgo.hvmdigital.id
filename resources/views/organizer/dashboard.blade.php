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
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 24px;">
        {{-- Greeting Box --}}
        <div class="mobile-p-3"
            style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 16px; padding: 16px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.02); height: 100%;">
            <div style="display: flex; align-items: center; gap: 16px;">
                @if($user->getAvatarUrl())
                    <img src="{{ $user->getAvatarUrl() }}" alt="Profile"
                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(29, 179, 73, 0.3); border: 2px solid #fff;">
                @else
                    <div
                        style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; font-weight: bold; box-shadow: 0 4px 10px rgba(29, 179, 73, 0.3);">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2
                        style="font-size: clamp(16px, 4vw, 18px); font-weight: 800; color: var(--color-text-primary); margin: 0 0 4px 0; letter-spacing: -0.3px; line-height: 1.3;">
                        {{ $greeting }}, {{ explode(' ', $user->name)[0] }}!</h2>
                    <div
                        style="font-size: 12px; color: var(--color-text-secondary); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span style="display:flex;align-items:center;gap:4px;"><i class="fas fa-id-badge"
                                style="color:var(--color-primary);"></i> Akun {{ ucfirst($user->subscription_plan) }}</span>
                        <span style="color:var(--color-border);">|</span>
                        <span style="display:flex;align-items:center;gap:4px;"><i class="fas fa-clock"
                                style="color:var(--color-primary);"></i> Berlaku s.d:
                            <strong>{{ $expiresText }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- App Info Card --}}
        <div class="mobile-p-3"
            style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 16px; padding: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); height: 100%; display: flex; flex-direction: column; position: relative; overflow: hidden;">
            <div
                style="position: absolute; top: 0; right: 0; width: 60px; height: 60px; background: linear-gradient(135deg, var(--color-primary), var(--grad-end)); opacity: 0.05; border-radius: 0 0 0 100%;">
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                <div
                    style="font-size: 11px; font-weight: 800; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="fas fa-bullhorn" style="margin-right:4px;"></i> Riwayat Update & Versi
                </div>
                <div
                    style="font-size: 12px; font-weight: 800; background: var(--color-surface-soft); padding: 4px 10px; border-radius: 12px; color: var(--color-text-primary); border: 1px solid var(--color-border);">
                    {{ \App\Models\WebSetting::get('app_version', 'v1.0.0-Beta') }}
                </div>
            </div>
            <div
                style="font-size: 12px; color: var(--color-text-secondary); line-height: 1.6; flex: 1; overflow-y: auto; max-height: 80px; white-space: pre-wrap; margin-top: 4px;">
                {{ \App\Models\WebSetting::get('app_changelog', 'Belum ada info update terbaru.') }}</div>
        </div>
    </div>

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
                        onPopoverRender: (popover, { config, state }) => {
                            const btnGroup = popover.wrapper.querySelector('.driver-popover-navigation-btns');
                            if (btnGroup) {
                                const btns = btnGroup.querySelectorAll('button');
                                btns.forEach(btn => {
                                    btn.style.backgroundColor = 'var(--color-primary)';
                                    btn.style.color = '#fff';
                                    btn.style.textShadow = 'none';
                                    btn.style.border = 'none';
                                });
                            }
                        },
                        onDestroyStarted: () => {
                            if (!tour.hasNextStep() || confirm('Yakin ingin menghentikan Tour ini?')) {
                                tour.destroy();
                                // Mark as completed in backend
                                fetch('{{ route("organizer.tour.complete") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                });
                            }
                        },
                        steps: [
                            { element: '#tour-dashboard', popover: { title: '<i class="fas fa-home"></i> Dashboard', description: 'Selamat Datang! Ini adalah pusat komando Anda. Di sini Anda bisa melihat ringkasan statistik dan jumlah event yang sedang aktif.', side: "right", align: 'start' } },
                            { element: '#tour-events', popover: { title: '<i class="fas fa-calendar-alt"></i> Event & Babak', description: 'Menu paling penting! Di sinilah Anda membuat event/kompetisi, mengatur sistem Babak (Penyisihan, Final), dan jadwal pendaftaran.', side: "right", align: 'start' } },
                            { element: '#tour-create-event', popover: { title: '<i class="fas fa-plus"></i> Tombol Buat Event', description: 'Klik tombol ini untuk mulai membuat event pertama Anda. Setelah membuat event, Anda akan bisa mengatur Soal dan Pesertanya secara detail di dalam menu event.', side: "bottom", align: 'start' } },
                            { element: '#tour-statistics', popover: { title: '<i class="fas fa-chart-line"></i> Statistik', description: 'Lacak skor, persebaran nilai, dan performa setiap peserta menggunakan grafik interaktif yang mudah dibaca.', side: "right", align: 'start' } },
                            { element: '#tour-certificates', popover: { title: '<i class="fas fa-award"></i> E-Sertifikat', description: 'Import desain E-Sertifikat Anda, tentukan posisi nama otomatis, dan bagikan e-sertifikat kepada ribuan peserta hanya dalam 1 klik!', side: "right", align: 'start' } },
                            { element: '#tour-leaderboard', popover: { title: '<i class="fas fa-trophy"></i> Leaderboard', description: 'Pantau klasemen sementara dari seluruh peserta secara real-time saat ujian sedang berlangsung.', side: "right", align: 'start' } },
                            { element: '#tour-settings', popover: { title: '<i class="fas fa-cog"></i> Pengaturan Akun', description: 'Ubah Logo, Nama Lembaga, dan informasi profil agar halaman event Anda terlihat profesional di mata peserta.', side: "right", align: 'start' } },
                            { element: '#tour-tutorial', popover: { title: '<i class="fas fa-book-reader"></i> Panduan Penggunaan', description: 'Jika Anda butuh bantuan, menu ini berisi video dan teks panduan lengkap cara penggunaan sistem.', side: "right", align: 'start' } },
                            { element: '#tour-billing', popover: { title: '<i class="fas fa-crown" style="color: #fef08a;"></i> Langganan & Tagihan', description: 'Cek sisa kuota peserta Anda di sini. Upgrade paket (PRO/VIP) kapan saja untuk membuka kuota tak terbatas dan fitur premium lainnya!', side: "right", align: 'start' } }
                        ]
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