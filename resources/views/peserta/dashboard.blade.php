@extends('layouts.app')

@php
    $user = auth()->user();
    $hasAvatar = (bool) $user->avatar_path;
@endphp

@section('title', 'Dashboard Peserta')
@section('page-title', 'Dashboard Peserta')

@section('content')
@if($participants->isEmpty())
    <div style="text-align:center;padding:80px 40px;background:var(--color-surface);border-radius:20px;border:2px dashed var(--color-border);">
        <div style="width:72px;height:72px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="fas fa-calendar-times" style="font-size:28px;color:#166534;"></i>
        </div>
        <h3 style="font-size:20px;font-weight:800;color:var(--color-text-primary);margin-bottom:8px;">Belum Terdaftar</h3>
        <p style="color:var(--color-text-tertiary);">Anda belum terdaftar di event manapun.<br>Hubungi penyelenggara untuk didaftarkan.</p>
    </div>
@else
    @php
        $hour = \Carbon\Carbon::now('Asia/Jakarta')->format('H');
        if ($hour < 11) $greeting = "Selamat Pagi";
        elseif ($hour < 15) $greeting = "Selamat Siang";
        elseif ($hour < 18) $greeting = "Selamat Sore";
        else $greeting = "Selamat Malam";
    @endphp

    {{-- Top Section: Greeting & App Info --}}
    <div style="margin-bottom: 24px;">
        {{-- Greeting Box --}}
        <div class="mobile-p-3" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 16px; padding: 16px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
            <div style="display: flex; align-items: center; gap: 16px;">
                {{-- Avatar --}}
                <div id="tour-avatar" style="position:relative;flex-shrink:0;cursor:pointer;" onclick="document.getElementById('avatarUploadModal').style.display='flex'">
                    @if(auth()->user()->getAvatarUrl())
                        <img src="{{ auth()->user()->getAvatarUrl() }}" alt="{{ auth()->user()->name }}" 
                            style="width:50px;height:50px;border-radius:50%;object-fit:cover;box-shadow:0 4px 10px rgba(29, 179, 73, 0.3);border:2px solid #fff;" />
                    @else
                        <div style="width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:bold;font-size:20px;box-shadow:0 4px 10px rgba(29, 179, 73, 0.3);border:2px solid #fff;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div style="position:absolute;bottom:-2px;right:-2px;width:20px;height:20px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.15);">
                        <i class="fas fa-camera" style="font-size:9px;color:var(--color-primary);"></i>
                    </div>
                </div>
                <div style="min-width:0;">
                    <h2 class="peserta-greeting-name" style="font-size: clamp(16px, 4vw, 18px); font-weight: 800; color: var(--color-text-primary); margin: 0 0 4px 0; letter-spacing: -0.3px; line-height: 1.3;">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                    @php $schoolName = $participants->first()?->institution; @endphp
                    <div class="peserta-greeting-school" style="font-size: 12px; color: var(--color-text-secondary); display: flex; align-items: center; gap: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <i class="fas fa-school" style="color:var(--color-primary);font-size:11px;flex-shrink:0;"></i>
                        <span style="overflow:hidden;text-overflow:ellipsis;">{{ $schoolName ?: 'Peserta Terdaftar' }}</span>
                    </div>
                    <div class="peserta-greeting-subtitle" style="font-size: 11.5px; color: var(--color-text-tertiary); display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 3px;">
                        <span style="display:flex;align-items:center;gap:4px;"><i class="fas fa-shield-alt" style="color:var(--color-primary);"></i> Pastikan koneksi internet stabil</span>
                        <span style="color:var(--color-border);">|</span>
                        <span style="display:flex;align-items:center;gap:4px;"><i class="fas fa-clock" style="color:var(--color-primary);"></i> Waktu Sistem:</span>
                    </div>
                </div>
            </div>
            <div class="mobile-only peserta-mobile-clock" style="text-align:right;">
                <div style="font-size:10px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:1px;margin-bottom:2px;">Waktu Sistem</div>
                <div id="clock-mobile" style="font-size:16px;font-weight:800;color:var(--color-primary);font-family:monospace;"></div>
            </div>
            <div style="text-align:right;display:none;" id="desktop-clock-container">
                <div style="font-size:10px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:1px;margin-bottom:2px;">Waktu Sistem</div>
                <div id="clock" style="font-size:16px;font-weight:800;color:var(--color-primary);font-family:monospace;"></div>
            </div>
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
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        @media(min-width: 992px) {
            .dashboard-top-layout {
                flex-direction: row;
            }
            .dashboard-banner-col {
                flex: 7; /* ~60% width */
            }
            .dashboard-stats-col {
                flex: 5; /* ~40% width */
            }
        }
    </style>

    {{-- Dashboard Top Layout (Matching Organizer) --}}
    <div class="dashboard-top-layout">
        {{-- Banner Slider --}}
        <div class="dashboard-banner-col">
            @php
                $banners = \App\Models\PartnerLogo::where('is_active', true)->where('type', 'banner')->orderBy('order', 'asc')->limit(5)->get();
            @endphp
            @if($banners->count() > 0)
            <div style="position:relative; width:100%; border-radius:16px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.05); background:#f1f5f9;" id="banner-container">
                <div id="banner-slider" style="display:flex;width:100%;transition:transform 0.5s ease-in-out;">
                    @foreach($banners as $banner)
                        <div style="min-width:100%;">
                            @if($banner->url)
                            <a href="{{ $banner->url }}" target="_blank" style="display:block;width:100%;">
                                <img src="{{ asset('storage/' . $banner->image_path) }}" style="display:block;width:100%;max-height:350px;object-fit:cover;object-position:center;border-radius:16px;" />
                            </a>
                            @else
                            <img src="{{ asset('storage/' . $banner->image_path) }}" style="display:block;width:100%;max-height:350px;object-fit:cover;object-position:center;border-radius:16px;" />
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Dots Indicator --}}
                @if($banners->count() > 1)
                <div style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:2;">
                    @foreach($banners as $i => $banner)
                    <div class="banner-dot {{ $i==0 ? 'active' : '' }}" style="width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.5);transition:.3s;" data-idx="{{ $i }}"></div>
                    @endforeach
                </div>
                @endif
            </div>
            
            <style>
                .banner-dot.active { background: #fff !important; transform: scale(1.3); }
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
            @endif
        </div>

        {{-- App Info & Stats Column --}}
        <div class="dashboard-stats-col">
            {{-- App Info Card (compact) --}}
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 16px; padding: 14px 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); position: relative; overflow: hidden; display: flex; flex-direction: column; flex: 1;">
                <div style="position: absolute; top: 0; right: 0; width: 50px; height: 50px; background: linear-gradient(135deg, var(--color-primary), var(--grad-end)); opacity: 0.05; border-radius: 0 0 0 100%;"></div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <span style="font-size:10px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:0.5px;"><i class="fas fa-bullhorn" style="margin-right:3px;"></i> Update Terbaru</span>
                    <span style="font-size:11px;font-weight:700;background:linear-gradient(135deg,var(--color-primary),var(--grad-end));color:#fff;padding:2px 8px;border-radius:20px;">{{ \App\Models\WebSetting::get('app_version', 'v1.0.0') }}</span>
                </div>
                <div style="font-size:12px;color:var(--color-text-secondary);line-height:1.6;white-space:pre-wrap;overflow-y:auto;padding-right:4px;flex:1;" class="custom-scroll">{{ \App\Models\WebSetting::get('app_changelog', 'Belum ada info update terbaru.') }}</div>
            </div>

            {{-- Participant Quick Stats --}}
            <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                <div style="background: var(--color-surface); padding: 16px; border-radius: 16px; border: 1px solid var(--color-border); text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
                    <div style="font-size: 24px; font-weight: 900; color: var(--color-primary); margin-bottom: 4px;">{{ $participants->count() }}</div>
                    <div style="font-size: 11px; font-weight: 700; color: var(--color-text-tertiary); text-transform: uppercase;">Event Terdaftar</div>
                </div>
                @php
                    $completedCount = $participants->filter(fn($p) => $p->status === 'completed')->count();
                @endphp
                <div style="background: var(--color-surface); padding: 16px; border-radius: 16px; border: 1px solid var(--color-border); text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
                    <div style="font-size: 24px; font-weight: 900; color: var(--color-success); margin-bottom: 4px;">{{ $completedCount }}</div>
                    <div style="font-size: 11px; font-weight: 700; color: var(--color-text-tertiary); text-transform: uppercase;">Event Selesai</div>
                </div>
            </div>
        </div>
    </div>

    @foreach($participants as $participant)
    @php
        $event = $participant->event;
        if (!$event) continue;
        $leaderboard = ($event->leaderboard_visible) ? $event->getLeaderboard(50) : collect();
        $myRank = null;
        $myScore = null;
        if ($leaderboard->isNotEmpty()) {
            $myEntry = $leaderboard->firstWhere('participant_id', $participant->id);
            $myRank = $myEntry ? $leaderboard->search(fn($r) => $r['participant_id'] === $participant->id) + 1 : null;
            $myScore = $myEntry ? $myEntry['total_score'] : null;
        }
    @endphp

    <div style="margin-bottom:32px;">
        <div class="dashboard-grid {{ ($event->leaderboard_visible && $leaderboard->isNotEmpty()) ? 'has-sidebar' : '' }}">
            
            {{-- Main Column (Left on Desktop) --}}
            <div>
                {{-- Event Header --}}
        <div style="background:var(--color-surface);border-radius:20px;border:1px solid var(--color-border);overflow:hidden;margin-bottom:16px;">
            {{-- Event Banner --}}
            @if($event->poster_image)
            <div style="height:120px;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));">
                <img src="{{ Storage::url($event->poster_image) }}" alt="" style="width:100%;height:100%;object-fit:cover;opacity:.3;">
                <div class="mobile-p-4" style="position:absolute;inset:0;padding: 16px 20px;display:flex;align-items:flex-end;">
                    <div>
                        <div style="font-size:11px;color:rgba(255,255,255,.6);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Event Aktif</div>
                        <h3 style="font-size:20px;font-weight:900;color:#fff;">{{ $event->name }}</h3>
                    </div>
                </div>
            </div>
            @else
            <div class="mobile-p-4" style="padding: 16px 20px;border-bottom:1px solid var(--color-border);">
                <div style="font-size:11px;color:var(--color-text-tertiary);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Event Aktif</div>
                <h3 style="font-size:18px;font-weight:900;color:var(--color-text-primary);">{{ $event->name }}</h3>
            </div>
            @endif

            <div class="mobile-p-4 mobile-stack" style="padding: 14px 16px;display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;">
                <div style="display:flex;flex-wrap:wrap;gap:20px;font-size:12px;color:var(--color-text-secondary);">
                    <span><i class="fas fa-user-graduate" style="color:var(--color-primary);margin-right:6px;"></i>{{ $participant->user->name }}</span>
                    <span><i class="fas fa-id-card" style="color:var(--color-primary);margin-right:6px;"></i><span style="font-family:monospace;font-weight:700;color:var(--color-primary);">{{ $participant->participant_code }}</span></span>
                    @if($participant->institution)<span><i class="fas fa-school" style="color:var(--color-primary);margin-right:6px;"></i>{{ $participant->institution }}</span>@endif
                    @if($participant->grade)<span><i class="fas fa-layer-group" style="color:var(--color-primary);margin-right:6px;"></i>{{ $participant->grade }}</span>@endif
                </div>
                <div class="peserta-stat-pills">
                    @if($myRank)
                    <div class="peserta-stat-pill peserta-stat-pill-primary">
                        <div class="peserta-stat-val">{{ $myRank }}</div>
                        <div class="peserta-stat-lbl">Peringkat</div>
                    </div>
                    <div class="peserta-stat-pill peserta-stat-pill-soft">
                        <div class="peserta-stat-val">{{ number_format($myScore, 1) }}</div>
                        <div class="peserta-stat-lbl">Total Poin</div>
                    </div>
                    @endif
                    <div class="peserta-stat-pill peserta-stat-pill-status {{ $participant->status==='active'?'is-active':($participant->status==='completed'?'is-completed':'is-registered') }}">
                        <div class="peserta-stat-status-txt">{{ $participant->status }}</div>
                        <div class="peserta-stat-lbl">Status</div>
                    </div>
                </div>
            </div>
            
            @if($event->isQualificationSystem())
            <div class="mobile-p-4 mobile-center" style="padding: 12px 16px;background:var(--color-surface-hover);border-top:1px solid var(--color-border);display:flex;justify-content:flex-end;">
                <a href="{{ route('peserta.bracket.show', $event) }}" class="btn btn-sm" style="background:linear-gradient(135deg, #1d4ed8, #2563eb);color:#fff;font-weight:700;border:none;box-shadow:0 4px 12px rgba(37,99,235,.2);">
                    <i class="fas fa-sitemap" style="margin-right:6px;"></i> Lihat Bagan Turnamen
                </a>
            </div>
            @endif

            @if($event->organizer && $event->organizer->is_youtube_tutorial_active && $event->organizer->youtube_tutorial_url)
            @php
                $ytUrl = $event->organizer->youtube_tutorial_url;
                $ytSkippable = $event->organizer->youtube_tutorial_skippable ?? true;
                // Convert watch URL to embed URL
                preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w-]+)/', $ytUrl, $matches);
                $ytEmbedId = $matches[1] ?? null;
                $ytEmbedUrl = $ytEmbedId ? "https://www.youtube.com/embed/{$ytEmbedId}?enablejsapi=1&rel=0&controls=0&modestbranding=1" : $ytUrl;
            @endphp
            <div class="peserta-yt-banner">
                <div class="peserta-yt-info">
                    <div class="peserta-yt-icon">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <div style="min-width:0;">
                        <div style="font-weight:800;font-size:13px;color:#991b1b;line-height:1.3;">Panduan Ujian Penyelenggara</div>
                        <div style="font-size:11.5px;color:#b91c1c;line-height:1.4;margin-top:2px;">Tonton video panduan sebelum memulai ujian.</div>
                    </div>
                </div>
                <button type="button" onclick="openYtModal('{{ $ytEmbedUrl }}', {{ $ytSkippable ? 'true' : 'false' }})" class="btn btn-sm peserta-yt-btn">
                    <i class="fas fa-play-circle"></i> Tonton Video
                </button>
            </div>
            @endif
        </div>

        @if($participant->is_champion)
        <div style="background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1px solid #fde68a;border-radius:16px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;gap:16px;box-shadow:0 4px 12px rgba(217,119,6,.05);">
            <div style="width:48px;height:48px;background:#fde68a;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-crown" style="color:#d97706;font-size:20px;"></i>
            </div>
            <div>
                <h4 style="font-size:15px;font-weight:800;color:#92400e;margin-bottom:4px;">Selamat Sang Juara!</h4>
                <p style="font-size:13px;color:#b45309;line-height:1.5;">Luar biasa! Anda berhasil memenangkan turnamen ini. Terima kasih telah berpartisipasi dan menunjukkan kemampuan terbaik Anda!</p>
            </div>
        </div>
        @elseif($participant->eliminated_at_round !== null)
        <div style="background:linear-gradient(135deg,#fef2f2,#fff1f2);border:1px solid #fecaca;border-radius:16px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;gap:16px;box-shadow:0 4px 12px rgba(220,38,38,.05);">
            <div style="width:48px;height:48px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-heart" style="color:#ef4444;font-size:20px;"></i>
            </div>
            <div>
                <h4 style="font-size:15px;font-weight:800;color:#b91c1c;margin-bottom:4px;">Tetap Semangat!</h4>
                <p style="font-size:13px;color:#991b1b;line-height:1.5;">Terima kasih atas partisipasi Anda! Sayang sekali Anda belum berhasil lolos ke babak selanjutnya. Jangan berkecil hati, terus belajar dan coba lagi di event berikutnya!</p>
            </div>
        </div>
        @elseif($participant->current_round_sequence > 1)
        @php
            $currentRoundInfo = $event->rounds->where('sequence', $participant->current_round_sequence)->first();
            $roundName = $currentRoundInfo ? $currentRoundInfo->name : 'babak selanjutnya';
        @endphp
        <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:16px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;gap:16px;box-shadow:0 4px 12px rgba(22,163,74,.05);">
            <div style="width:48px;height:48px;background:#bbf7d0;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-bullhorn" style="color:#16a34a;font-size:20px;"></i>
            </div>
            <div>
                <h4 style="font-size:15px;font-weight:800;color:#166534;margin-bottom:4px;">Selamat! Anda Lolos ke {{ $roundName }}</h4>
                <p style="font-size:13px;color:#15803d;line-height:1.5;">Luar biasa! Anda berhasil melaju ke {{ $roundName }}. Persiapkan diri Anda sebaik mungkin untuk ujian berikutnya.</p>
            </div>
        </div>
        @elseif($participant->status === 'disqualified')
        <div style="background:linear-gradient(135deg,#fef2f2,#fff1f2);border:1px solid #fecaca;border-radius:16px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;gap:16px;box-shadow:0 4px 12px rgba(220,38,38,.05);">
            <div style="width:48px;height:48px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-ban" style="color:#ef4444;font-size:20px;"></i>
            </div>
            <div>
                <h4 style="font-size:15px;font-weight:800;color:#b91c1c;margin-bottom:4px;">Didiskualifikasi</h4>
                <p style="font-size:13px;color:#991b1b;line-height:1.5;">Mohon maaf, kepesertaan Anda telah didiskualifikasi karena melanggar ketentuan yang berlaku.</p>
                <p style="font-size:13px;color:#991b1c;line-height:1.5;">Mohon maaf, kepesertaan Anda telah didiskualifikasi karena melanggar ketentuan yang berlaku.</p>
            </div>
        </div>
        @endif
        
                {{-- Rounds Section --}}
                <h3 id="tour-exam" style="font-size:16px;font-weight:900;color:var(--color-text-primary);margin-bottom:16px;">
                    <i class="fas fa-layer-group" style="margin-right:6px;color:var(--color-primary);"></i>Babak Ujian
                </h3>

                @if($event->rounds->isEmpty())
                    <div style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:14px;padding:24px;text-align:center;">
                        <p style="font-size:13px;color:var(--color-text-tertiary);">Belum ada babak ujian yang tersedia.</p>
                    </div>
                @else
                    @foreach($participant->event->rounds as $round)
                    @php
                        $session   = $participant->sessionForRound($round->id);
                        $isOpen    = $round->isOpen();
                        $isDone    = $session && $session->isSubmitted();
                        $isOngoing = $session && $session->status === 'ongoing';
                        $isFuture  = now()->lt($round->start_time);
                        $isClosed  = !$isOpen && !$isDone && !$isOngoing && !$isFuture;
                        
                        $qualificationStatus = 'qualified';
                        if ($event->isQualificationSystem()) {
                            if ($participant->eliminated_at_round && $participant->eliminated_at_round < $round->sequence) {
                                $qualificationStatus = 'eliminated';
                            } else {
                                $maxAllowedRound = max(1, $participant->current_round_sequence);
                                if ($maxAllowedRound < $round->sequence) {
                                    $qualificationStatus = 'locked';
                                }
                            }
                        }
                    @endphp
                    <div class="mobile-p-3" style="background:var(--color-surface);border:1px solid {{ $isOpen?'var(--color-primary)':($isDone?'#bbf7d0':($isOngoing?'#fef9c3':'var(--color-border)')) }};border-radius:16px;padding: 16px;margin-bottom:10px;display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center;transition:.2s;">
                        <div style="flex:1;min-width:240px;">
                            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:6px;">
                                <span style="width:26px;height:26px;background:linear-gradient(135deg,#dcfce7,#16a34a);border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:900;color:#166534;flex-shrink:0;">{{ $round->sequence }}</span>
                                <h4 style="font-size:14px;font-weight:800;color:var(--color-text-primary);">{{ $round->name }}</h4>
                                @if($isOngoing)
                                    <span style="background:#fef9c3;color:#92400e;padding:2px 10px;border-radius:100px;font-size:11px;font-weight:700;"><i class="fas fa-circle" style="font-size:7px;color:#d97706;"></i> Sedang Dikerjakan</span>
                                @elseif($isDone)
                                    <span style="background:#dcfce7;color:#166534;padding:2px 10px;border-radius:100px;font-size:11px;font-weight:700;"><i class="fas fa-check" style="font-size:10px;"></i> Selesai</span>
                                @elseif($isOpen)
                                    <span style="background:#dbeafe;color:#1d4ed8;padding:2px 10px;border-radius:100px;font-size:11px;font-weight:700;animation:pulse-soft 2s infinite;"><i class="fas fa-circle" style="font-size:7px;"></i> Sedang Dibuka</span>
                                @endif
                            </div>
                            <div style="font-size:11px;color:var(--color-text-tertiary);display:flex;gap:16px;flex-wrap:wrap;">
                                <span><i class="fas fa-clock" style="margin-right:4px;"></i>{{ $round->start_time->format('d M Y H:i') }} — {{ $round->end_time->format('H:i') }}</span>
                                <span><i class="fas fa-stopwatch" style="margin-right:4px;"></i>{{ $round->duration_minutes }} menit</span>
                                <span><i class="fas fa-question-circle" style="margin-right:4px;"></i>{{ $round->max_questions }} soal</span>
                                @if($isDone && $session)
                                <span style="color:var(--color-primary);font-weight:700;"><i class="fas fa-star" style="margin-right:4px;"></i>Skor: {{ number_format($session->total_score, 1) }}</span>
                                @endif
                            </div>
                        </div>

                        <div style="margin-left:16px;flex-shrink:0;">
                            @if($qualificationStatus === 'eliminated')
                                <span style="background:#fef2f2;color:#ef4444;padding:6px 16px;border-radius:100px;font-size:12px;font-weight:700;"><i class="fas fa-times-circle"></i> Gugur</span>
                            @elseif($qualificationStatus === 'locked')
                                <span style="background:#f3f4f6;color:#6b7280;padding:6px 16px;border-radius:100px;font-size:12px;font-weight:700;"><i class="fas fa-lock"></i> Menunggu Pengumuman</span>
                            @elseif($isDone)
                                <a href="{{ route('peserta.result', $session) }}" class="btn btn-secondary btn-sm" style="font-weight:700;">
                                    <i class="fas fa-chart-bar"></i> Lihat Hasil
                                </a>
                            @elseif($isOngoing)
                                <a href="{{ route('peserta.exam.show', $session->token) }}" class="btn btn-primary btn-sm" style="background:#ca8a04;border-color:#ca8a04;font-weight:700;animation:pulse-soft 2s infinite;">
                                    <i class="fas fa-play"></i> Lanjutkan
                                </a>
                            @elseif($isOpen)
                                @php
                                    $requireAvatar = $event->organizer && $event->organizer->require_participant_avatar;
                                @endphp
                                <form method="POST" action="{{ route('peserta.exam.start', $round) }}" id="startForm-{{ $round->id }}" onsubmit="startWithJitter(event, this, {{ $requireAvatar ? 'true' : 'false' }}, {{ $hasAvatar ? 'true' : 'false' }}, {{ $round->auto_submit_threshold }}, {{ $event->participants()->count() }})">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm" id="startBtn-{{ $round->id }}" style="font-weight:700;">
                                        <i class="fas fa-play-circle"></i> Mulai Ujian
                                    </button>
                                </form>
                            @elseif($isFuture)
                                <div style="text-align:center;">
                                    <span style="background:#f3f4f6;color:#6b7280;padding:6px 16px;border-radius:100px;font-size:12px;font-weight:700;"><i class="fas fa-hourglass-start"></i> Belum Mulai</span>
                                    <div style="font-size:11px;color:var(--color-text-tertiary);margin-top:4px;" id="countdown-{{ $round->id }}" data-time="{{ $round->start_time->timestamp }}"></div>
                                </div>
                            @else
                                <span style="background:#f3f4f6;color:#9ca3af;padding:6px 16px;border-radius:100px;font-size:12px;font-weight:700;"><i class="fas fa-lock"></i> Ditutup</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>

            {{-- Leaderboard Mini Widget --}}
            @if($event->leaderboard_visible && $leaderboard->isNotEmpty())
            <div id="tour-leaderboard-widget">
                <div style="font-size:12px;font-weight:700;color:var(--color-text-tertiary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">
                    <i class="fas fa-trophy" style="margin-right:6px;color:#ca8a04;"></i>Leaderboard
                    <span style="margin-left:8px;background:#dcfce7;color:#166534;padding:2px 8px;border-radius:100px;font-size:10px;font-weight:700;">LIVE</span>
                </div>
                <div style="background:var(--color-surface);border-radius:16px;border:1px solid var(--color-border);overflow:hidden;">
                    {{-- My Position (if not in top) --}}
                    @if($myRank && $myRank > 10)
                    <div style="padding:14px 18px;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:12px;color:rgba(255,255,255,.8);font-weight:600;">Posisi kamu saat ini</span>
                        <span style="font-size:16px;font-weight:900;color:#fff;">#{{ $myRank }}</span>
                    </div>
                    @endif

                    {{-- Motivational (if not qualified / no score yet) --}}
                    @if(!$myRank || $myScore == 0)
                    <div style="padding:16px 18px;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-bottom:1px solid #fde68a;">
                        <div style="display:flex;gap:10px;align-items:flex-start;">
                            <i class="fas fa-fire" style="color:#d97706;margin-top:2px;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:800;font-size:13px;color:#92400e;margin-bottom:2px;">Semangat Berjuang!</div>
                                <div style="font-size:12px;color:#a16207;line-height:1.5;">Kamu belum mulai ujian. Setiap juara pernah jadi pemula. Ini saatnya buktikan kemampuanmu!</div>
                            </div>
                        </div>
                    </div>
                    @elseif($participant->status === 'disqualified')
                    <div style="padding:16px 18px;background:linear-gradient(135deg,#fff7ed,#ffedd5);border-bottom:1px solid #fed7aa;">
                        <div style="display:flex;gap:10px;align-items:flex-start;">
                            <i class="fas fa-heart" style="color:#ea580c;margin-top:2px;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:800;font-size:13px;color:#9a3412;margin-bottom:2px;">Jangan Patah Semangat!</div>
                                <div style="font-size:12px;color:#c2410c;line-height:1.5;">Kegagalan adalah batu loncatan menuju kesuksesan. Terus belajar, dan kamu pasti akan bersinar di kompetisi berikutnya! 💪</div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Top entries --}}
                    <div style="padding:8px 0;">
                        @foreach($leaderboard->take(10) as $i => $row)
                        @php
                            $rank = $i + 1;
                            $isMe = $row['participant_id'] === $participant->id;
                            $medalColors = [1=>'#fbbf24', 2=>'#94a3b8', 3=>'#d97706'];
                        @endphp
                        <div style="padding:10px 18px;display:flex;align-items:center;gap:12px;{{ $isMe?'background:linear-gradient(90deg,#f0fdf4,#dcfce7);border-left:3px solid var(--color-primary);':'' }}transition:.15s;cursor:pointer;" onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background='{{ $isMe?'linear-gradient(90deg,#f0fdf4,#dcfce7)':'' }}'" onclick='showIdCard({name:`{{ addslashes($row["name"]) }}`, institution:`{{ addslashes($row["institution"]) }}`, major:`{{ addslashes($row["major"] ?? "") }}`, rank:{{ $rank }}, avatar_url:`{{ $row["avatar_url"] ?? "" }}`})'>
                            {{-- Rank --}}
                            <div style="width:26px;text-align:center;flex-shrink:0;">
                                @if(isset($medalColors[$rank]))
                                    <div style="width:24px;height:24px;background:{{ $medalColors[$rank] }};border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-medal" style="color:#fff;font-size:11px;"></i>
                                    </div>
                                @else
                                    <span style="font-size:13px;font-weight:800;color:var(--color-text-tertiary);">{{ $rank }}</span>
                                @endif
                            </div>
                            {{-- Avatar --}}
                            <div style="flex-shrink:0;">
                                @if(!empty($row['avatar_url']))
                                    <img src="{{ $row['avatar_url'] }}" alt="{{ $row['name'] }}" style="width:28px;height:28px;border-radius:8px;object-fit:cover;border:1px solid var(--color-border);" />
                                @else
                                    <div style="width:28px;height:28px;border-radius:8px;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);font-weight:800;font-size:11px;border:1px solid var(--color-border);">
                                        {{ strtoupper(substr($row['name'], 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            {{-- Name --}}
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:{{ $isMe?'900':'700' }};font-size:13px;color:{{ $isMe?'var(--color-primary)':'var(--color-text-primary)' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $isMe ? '⟶ Kamu' : $row['name'] }}
                                </div>
                                <div style="font-size:11px;color:var(--color-text-tertiary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $row['institution'] }}</div>
                            </div>
                            {{-- Score --}}
                            <div style="font-size:15px;font-weight:900;color:{{ isset($medalColors[$rank])?$medalColors[$rank]:'var(--color-primary)' }};flex-shrink:0;">
                                {{ number_format($row['total_score'], 1) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- View Full --}}
                    <div style="padding:12px 18px;border-top:1px solid var(--color-border);text-align:center;">
                        <a href="{{ route('peserta.leaderboard', $event) }}" style="font-size:12px;color:var(--color-primary);font-weight:700;text-decoration:none;">
                            Lihat Klasemen Lengkap <i class="fas fa-arrow-right" style="font-size:11px;"></i>
                        </a>
                    </div>
                </div>

                {{-- Last updated --}}
                <p style="font-size:11px;color:var(--color-text-tertiary);text-align:center;margin-top:8px;">
                    <i class="fas fa-sync-alt" style="margin-right:4px;"></i>Muat ulang untuk pembaruan
                </p>
            </div>
            @endif
        </div>
    </div>
    @endforeach
@endif

<style>
@keyframes pulse-soft { 0%,100%{opacity:1} 50%{opacity:.7} }

.peserta-stat-pills {
    display: flex;
    align-items: stretch;
    gap: 8px;
    flex-wrap: wrap;
}
.peserta-stat-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 86px;
    padding: 8px 14px;
    border-radius: 12px;
    text-align: center;
}
.peserta-stat-pill-primary {
    background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
    color: #fff;
}
.peserta-stat-pill-soft {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
}
.peserta-stat-pill-status.is-active { background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; }
.peserta-stat-pill-status.is-completed { background: #f3f4f6; border: 1px solid #e5e7eb; color: #4b5563; }
.peserta-stat-pill-status.is-registered { background: #fef9c3; border: 1px solid #fde68a; color: #92400e; }
.peserta-stat-val { font-size: 18px; font-weight: 900; line-height: 1.15; }
.peserta-stat-status-txt { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .4px; line-height: 1.3; }
.peserta-stat-lbl { font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; opacity: .82; margin-top: 2px; }

.peserta-yt-banner {
    padding: 12px 16px;
    background: linear-gradient(135deg, #fef2f2, #fff5f5);
    border-top: 1px solid #fecaca;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.peserta-yt-info {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
}
.peserta-yt-icon {
    width: 36px;
    height: 36px;
    background: #ef4444;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #fff;
    font-size: 17px;
}
.peserta-yt-btn {
    background: #ef4444;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    padding: 8px 14px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 3px 10px rgba(239, 68, 68, .2);
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

@media (max-width: 768px) {
    .peserta-greeting-subtitle,
    .peserta-mobile-clock {
        display: none !important;
    }
    .peserta-greeting-name {
        margin-bottom: 0 !important;
    }
    .peserta-stat-pills {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(85px, 1fr));
        gap: 8px;
    }
    .peserta-stat-pill {
        min-width: 0;
        padding: 8px 10px;
    }
    .peserta-stat-val { font-size: 16px; }
    .peserta-yt-banner {
        padding: 12px 14px;
        gap: 10px;
    }
    .peserta-yt-btn {
        width: 100%;
        justify-content: center;
        padding: 9px 12px;
    }
}
</style>

<script>
// Live clock
function updateClock() {
    const el = document.getElementById('clock');
    if (!el) return;
    const now = new Date();
    el.textContent = now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateClock();
setInterval(updateClock, 1000);

// Countdown timers
document.querySelectorAll('[data-time]').forEach(el => {
    const target = parseInt(el.getAttribute('data-time')) * 1000;
    function tick() {
        const diff = target - Date.now();
        if (diff <= 0) { el.textContent = 'Segera dibuka...'; return; }
        const h = Math.floor(diff/3600000);
        const m = Math.floor((diff%3600000)/60000);
        const s = Math.floor((diff%60000)/1000);
        el.textContent = `${h}j ${m}m ${s}d lagi`;
    }
    tick();
    setInterval(tick, 1000);
});

    function startWithJitter(e, form, requireAvatar, hasAvatar, maxViolations, participantCount) {
        e.preventDefault();

        if (requireAvatar && !hasAvatar) {
            document.getElementById('avatarUploadModal').style.display = 'flex';
            if (typeof showAlert === 'function') {
                showAlert('Wajib Foto Profil', 'Penyelenggara mewajibkan Anda untuk mengunggah foto profil terlebih dahulu sebelum dapat memulai ujian.', 'warning');
            } else {
                alert('Wajib Foto Profil! Penyelenggara mewajibkan Anda untuk mengunggah foto profil terlebih dahulu.');
            }
            return;
        }

        const msg = `<div style="text-align:left;line-height:1.6;font-size:14px;color:var(--color-text-secondary);">
            Mulai ujian sekarang? Timer akan langsung berjalan setelah Anda menekan tombol.<br><br>
            @if($event->getSetting('anti_cheat_enabled', true))
            <div style="background:#fef2f2;border:1px solid #fecaca;padding:12px;border-radius:12px;color:#dc2626;margin-bottom:12px;">
                <b>⚠️ PERHATIAN: SISTEM AUTO-SUBMIT</b><br>
                Sistem memantau ketat aktivitas Anda. <b>Batas pelanggaran: maksimal ${maxViolations}x.</b><br>
                Pelanggaran tercatat jika Anda:<br>
                • Membuka halaman/tab lain<br>
                • Keluar dari mode layar penuh<br>
                • Melakukan copy/paste atau klik kanan<br><br>
                Jika melanggar batas, ujian akan <b>otomatis terkirim (auto-submit)</b>.
            </div>
            @endif
            Pastikan koneksi internet stabil!
        </div>`;

    showConfirm('Konfirmasi Ujian', msg, 'warning').then(res => {
        if (!res) return;

        // ══════════════════════════════════════════════════
        // ADAPTIVE JITTER: Delay menyesuaikan jumlah peserta
        // ══════════════════════════════════════════════════
        let maxJitter = 12; // default < 100 peserta
        if (participantCount > 0) {
            maxJitter = 10 + (Math.floor(participantCount / 100) * 10);
        }
        
        const jitterSec = Math.floor(Math.random() * (maxJitter - 1)) + 2; // 2 to maxJitter seconds
        const btn = form.querySelector('button[type="submit"]');
        let countdown = jitterSec;

        if (btn) {
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btn.style.cursor = 'not-allowed';
        }

        // Tampilkan countdown visual
        const countdownInterval = setInterval(() => {
            if (btn) {
                btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Menyambung (${countdown}s)...`;
            }
            countdown--;
            if (countdown < 0) {
                clearInterval(countdownInterval);
                form.submit();
            }
        }, 1000);

        if (btn) {
            btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Menyambung (${jitterSec}s)...`;
        }
    });
}


</script>
@endsection

@push('scripts')
<script>
function waitForModalClose(modalId) {
    return new Promise((resolve) => {
        const modal = document.getElementById(modalId);
        if (!modal || getComputedStyle(modal).display === 'none') {
            resolve();
            return;
        }
        const observer = new MutationObserver(() => {
            if (getComputedStyle(modal).display === 'none') {
                observer.disconnect();
                resolve();
            }
        });
        observer.observe(modal, { attributes: true, attributeFilter: ['style', 'class'] });
    });
}

function isAnyModalOpen() {
    const ids = ['global-modal', 'avatarUploadModal', 'ytModal', 'idCardModal'];
    return ids.some(id => {
        const el = document.getElementById(id);
        return el && getComputedStyle(el).display !== 'none';
    });
}

function startPesertaTour() {
    const forcePesertaTour = sessionStorage.getItem('force_peserta_tour') === 'true';
    const serverForceTour = {{ \App\Models\WebSetting::get('peserta_tour_active', false) ? 'true' : 'false' }};

    if (serverForceTour) {
        fetch('/api/clear-peserta-tour', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }).catch(() => {});
    }

    if (typeof window.driver === 'undefined' || !window.driver.js || !window.driver.js.driver) {
        return;
    }

    if (localStorage.getItem('peserta_tour_completed') && !forcePesertaTour && !serverForceTour) {
        return;
    }

    sessionStorage.removeItem('force_peserta_tour');
    localStorage.removeItem('peserta_tour_completed');

    let rawSteps = [];

    if (window.innerWidth < 992) {
        rawSteps = [
            { element: '#tour-avatar', popover: { title: 'Profil Anda', description: 'Klik di sini untuk mengganti foto profil Anda dengan mudah.', side: "bottom", align: 'start' } },
            { element: '#tour-exam', popover: { title: 'Masuk Ujian', description: 'Di sini Anda bisa melihat daftar ujian dan menekan tombol Mulai Ujian.', side: "top", align: 'start' } },
            { element: '#tour-leaderboard-widget', popover: { title: 'Leaderboard', description: 'Pantau peringkat Anda secara real-time bersaing dengan peserta lain.', side: "top", align: 'start' } },
            {
                element: 'body',
                popover: {
                    title: 'Menu Lainnya',
                    description: 'Untuk melihat E-Sertifikat dan Leaderboard lengkap, klik tombol garis tiga (menu) di sudut layar.',
                    side: "center",
                    align: 'center'
                }
            }
        ];
    } else {
        rawSteps = [
            { element: '#tour-avatar', popover: { title: 'Profil Anda', description: 'Klik di sini untuk mengganti foto profil Anda dengan mudah.', side: "right", align: 'start' } },
            { element: '#tour-exam', popover: { title: 'Masuk Ujian', description: 'Di bagian ini Anda bisa melihat daftar babak dan menekan tombol Mulai Ujian.', side: "bottom", align: 'start' } },
            { element: '#tour-leaderboard-widget', popover: { title: 'Leaderboard', description: 'Pantau peringkat Anda secara real-time.', side: "left", align: 'start' } },
            { element: '#tour-peserta-events', popover: { title: 'Cek Sertifikat & E-Raport', description: 'Setelah ujian selesai, Anda bisa mengunduh E-Sertifikat dan E-Raport di menu ini.', side: "right", align: 'start' } },
            { element: '#tour-peserta-leaderboard', popover: { title: 'Leaderboard Nasional', description: 'Lihat klasemen lengkap dari seluruh peserta di menu ini.', side: "right", align: 'start' } }
        ];
    }

    // Only keep steps whose target element exists and is visible in the layout
    const tourSteps = rawSteps.filter(step => {
        if (step.element === 'body') return true;
        const el = document.querySelector(step.element);
        return el && el.offsetParent !== null;
    });

    if (tourSteps.length === 0 || isAnyModalOpen()) {
        return;
    }

    const driverObj = window.driver.js.driver;
    const tour = driverObj({
        showProgress: true,
        animate: false,
        allowClose: true,
        overlayClickNext: false,
        overlayColor: 'rgba(0, 0, 0, 0.7)',
        progressText: 'Langkah @{{current}} dari @{{total}}',
        doneBtnText: 'Selesai',
        nextBtnText: 'Lanjut →',
        prevBtnText: '← Kembali',
        steps: tourSteps,
        onDestroyStarted: () => {
            tour.destroy();
            localStorage.setItem('peserta_tour_completed', 'true');
        }
    });

    tour.drive();

    // Fail-safe: if popover fails to render, clean up overlay so user is never stuck
    setTimeout(() => {
        const pop = document.querySelector('.driver-popover');
        if (!pop || getComputedStyle(pop).display === 'none') {
            tour.destroy();
        }
    }, 300);
}

document.addEventListener('DOMContentLoaded', async function() {
    const userId = {{ auth()->user()->id }};
    const storageKey = 'welcome_shown_' + userId;

    if (!localStorage.getItem(storageKey)) {
        const welcomeMessage = `
            <div style="text-align:center;margin-bottom:16px;line-height:1.6;">
                Selamat datang di sistem CBT Premium Platform Ujian Digital! Kami sangat bangga Anda dapat berpartisipasi dalam ajang tingkat nasional ini.<br><br>
                Siapkan diri Anda dengan baik, pastikan koneksi internet stabil, dan jadilah sang juara!
            </div>
            <div style="text-align:center;padding-top:12px;border-top:1px solid #e5e7eb;font-size:11px;color:#6b7280;margin-top:16px;">
                Supported & Developed by <a href="https://hvmdigital.id" target="_blank" style="color:var(--color-primary);font-weight:700;text-decoration:none;">hvmdigital.id</a>
            </div>
        `;
        await showAlert('Selamat Datang! <i class="fas fa-hand-sparkles" style="color:#fbbf24;"></i>', welcomeMessage, 'info');
        localStorage.setItem(storageKey, 'true');

        @if(!auth()->user()->avatar_path)
        await new Promise(r => setTimeout(r, 300));
        const res = await showConfirm(
            'Lengkapi Profil Anda! <i class="fas fa-camera-retro" style="color:#3b82f6;"></i>',
            '<div style="text-align:center;line-height:1.6;">Foto profil Anda masih kosong.<br>Ayo perbarui sekarang agar identitas Anda terlihat lebih profesional dan mudah dikenali oleh penyelenggara!</div>',
            'warning'
        );
        if (res) {
            document.getElementById('avatarUploadModal').style.display = 'flex';
            await waitForModalClose('avatarUploadModal');
        }
        @endif
    } else {
        @if(!auth()->user()->avatar_path)
        const avatarKey = 'avatar_prompt_' + userId;
        if (!sessionStorage.getItem(avatarKey)) {
            sessionStorage.setItem(avatarKey, 'true');
            await new Promise(r => setTimeout(r, 400));
            const res = await showConfirm(
                'Lengkapi Profil Anda! <i class="fas fa-camera-retro" style="color:#3b82f6;"></i>',
                '<div style="text-align:center;line-height:1.6;">Foto profil Anda masih kosong.<br>Ayo perbarui sekarang agar identitas Anda terlihat lebih profesional!</div>',
                'warning'
            );
            if (res) {
                document.getElementById('avatarUploadModal').style.display = 'flex';
                await waitForModalClose('avatarUploadModal');
            }
        }
        @endif
    }

    // Wait for any other modal (e.g. YouTube tutorial) if open, then start guide tour safely
    await waitForModalClose('ytModal');
    setTimeout(() => {
        startPesertaTour();
    }, 350);
});

function previewAvatar(input) {
    const container = document.getElementById('avatarPreviewContainer');
    const preview = document.getElementById('avatarPreview');
    const fileName = document.getElementById('avatarFileName');
    const file = input.files[0];
    if (file) {
        fileName.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@include('components.id-card-modal')

{{-- YouTube Tutorial Popup Modal --}}
<div id="ytModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,.85);backdrop-filter:blur(8px);align-items:center;justify-content:center;flex-direction:column;gap:16px;">
    {{-- Top bar --}}
    <div style="width:100%;max-width:900px;padding:0 16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:36px;height:36px;background:#ef4444;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="fab fa-youtube" style="color:#fff;font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#fff;">Panduan Ujian</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);">Tonton video dari penyelenggara</div>
            </div>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <button id="ytSkipBtn" onclick="closeYtModal()" style="display:none;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;padding:8px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer;transition:.2s;white-space:nowrap;" onmouseover="this.style.background='rgba(255,255,255,.2)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
                <i class="fas fa-forward" style="margin-right:6px;"></i>Lewati Video
            </button>
            <button id="ytCloseBtn" onclick="closeYtModal()" style="display:none;width:36px;height:36px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:10px;font-size:16px;cursor:pointer;transition:.2s;flex-shrink:0;" onmouseover="this.style.background='rgba(239,68,68,.5)'" onmouseout="this.style.background='rgba(255,255,255,.1)'" title="Tutup (ESC)">
                <i class="fas fa-times"></i>
            </button>
            <button id="ytMustWatchLabel" style="display:none;background:rgba(239,68,68,.2);border:1px solid rgba(239,68,68,.4);color:#fca5a5;padding:8px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:default;white-space:nowrap;">
                <i class="fas fa-lock" style="margin-right:6px;"></i>Wajib Ditonton
            </button>
        </div>
    </div>

    {{-- Video container --}}
    <div style="width:100%;max-width:900px;padding:0 16px;position:relative;">
        <div style="position:relative;padding-bottom:56.25%;height:0;background:#000;border-radius:16px;overflow:hidden;box-shadow:0 32px 80px rgba(0,0,0,.6);">
            <iframe id="ytIframe" src="" frameborder="0" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture;fullscreen" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;border-radius:16px;"></iframe>
        </div>
    </div>

    {{-- Countdown for non-skippable --}}
    <div id="ytCountdownWrap" style="display:none;text-align:center;">
        <div style="font-size:12px;color:rgba(255,255,255,.5);margin-bottom:4px;">Tombol tutup akan muncul setelah video selesai</div>
        <div id="ytCountdownTimer" style="font-size:20px;font-weight:900;color:#fca5a5;font-family:monospace;"></div>
    </div>
</div>

<script>
let ytModalOpen = false;
let ytCountdownInterval = null;
let ytSkippable = true;

function openYtModal(embedUrl, skippable) {
    ytSkippable = skippable;
    document.getElementById('ytIframe').src = embedUrl + '&autoplay=1';
    document.getElementById('ytModal').style.display = 'flex';
    ytModalOpen = true;

    if (skippable) {
        const skipBtn = document.getElementById('ytSkipBtn');
        skipBtn.style.display = 'flex';
        skipBtn.style.alignItems = 'center';
        skipBtn.style.justifyContent = 'center';

        const closeBtn = document.getElementById('ytCloseBtn');
        closeBtn.style.display = 'flex';
        closeBtn.style.alignItems = 'center';
        closeBtn.style.justifyContent = 'center';

        document.getElementById('ytMustWatchLabel').style.display = 'none';
        document.getElementById('ytCountdownWrap').style.display = 'none';
    } else {
        document.getElementById('ytSkipBtn').style.display = 'none';
        document.getElementById('ytCloseBtn').style.display = 'none';
        document.getElementById('ytMustWatchLabel').style.display = 'inline-flex';
        document.getElementById('ytCountdownWrap').style.display = 'block';

        // Show close button after 60 seconds for non-skippable
        let secondsLeft = 60;
        const timerEl = document.getElementById('ytCountdownTimer');
        timerEl.textContent = '00:' + String(secondsLeft).padStart(2,'0');
        ytCountdownInterval = setInterval(() => {
            secondsLeft--;
            timerEl.textContent = '00:' + String(secondsLeft).padStart(2,'0');
            if (secondsLeft <= 0) {
                clearInterval(ytCountdownInterval);
                document.getElementById('ytCountdownWrap').style.display = 'none';
                document.getElementById('ytMustWatchLabel').style.display = 'none';
                
                const closeBtn = document.getElementById('ytCloseBtn');
                closeBtn.style.display = 'flex';
                closeBtn.style.alignItems = 'center';
                closeBtn.style.justifyContent = 'center';
            }
        }, 1000);
    }
}

function closeYtModal() {
    document.getElementById('ytModal').style.display = 'none';
    document.getElementById('ytIframe').src = '';
    ytModalOpen = false;
    if (ytCountdownInterval) { clearInterval(ytCountdownInterval); ytCountdownInterval = null; }
}

// ESC key to close (only when skippable)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && ytModalOpen && ytSkippable) {
        closeYtModal();
    }
});

// Clock Updates
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
    const clockDesktop = document.getElementById('clock');
    const clockMobile = document.getElementById('clock-mobile');
    if (clockDesktop) clockDesktop.innerText = timeString;
    if (clockMobile) clockMobile.innerText = timeString;
}
setInterval(updateClock, 1000);
updateClock();
</script>

{{-- Avatar Upload Modal --}}
<div id="avatarUploadModal" onclick="if(event.target===this)this.style.display='none'" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.5);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:24px;padding:36px;max-width:420px;width:90%;box-shadow:0 32px 64px rgba(0,0,0,.15);position:relative;animation:fadeInUp .3s ease;">
        <button onclick="document.getElementById('avatarUploadModal').style.display='none'" style="position:absolute;top:16px;right:16px;background:var(--color-surface-soft);border:none;width:32px;height:32px;border-radius:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);transition:.2s;" onmouseover="this.style.background='#fee2e2';this.style.color='#ef4444'" onmouseout="this.style.background='var(--color-surface-soft)';this.style.color='var(--color-text-secondary)'">
            <i class="fas fa-times"></i>
        </button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:72px;height:72px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fas fa-camera-retro" style="font-size:28px;color:#3b82f6;"></i>
            </div>
            <h3 style="font-size:20px;font-weight:900;color:var(--color-text-primary);margin-bottom:4px;">Perbarui Foto Profil</h3>
            <p style="font-size:13px;color:var(--color-text-tertiary);">Unggah foto terbaik Anda. Format: JPG, PNG, WebP (maks 5MB)</p>
        </div>
        <form method="POST" action="{{ route('peserta.profile.avatar') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:20px;">
                <div id="avatarPreviewContainer" style="display:none;text-align:center;margin-bottom:16px;">
                    <img id="avatarPreview" src="" alt="Preview" style="width:120px;height:120px;border-radius:20px;object-fit:cover;border:3px solid var(--color-border);" />
                </div>
                <label for="avatarInput" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:28px;border:2px dashed var(--color-border);border-radius:16px;cursor:pointer;transition:.2s;background:var(--color-surface-soft);" onmouseover="this.style.borderColor='var(--color-primary)';this.style.background='#f0fdf4'" onmouseout="this.style.borderColor='var(--color-border)';this.style.background='var(--color-surface-soft)'">
                    <i class="fas fa-cloud-upload-alt" style="font-size:24px;color:var(--color-primary);"></i>
                    <span style="font-size:14px;font-weight:700;color:var(--color-text-primary);">Klik untuk memilih foto</span>
                    <span id="avatarFileName" style="font-size:12px;color:var(--color-text-tertiary);">Belum ada file dipilih</span>
                </label>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none" onchange="previewAvatar(this)" />
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;font-weight:800;border-radius:14px;">
                <i class="fas fa-save" style="margin-right:8px;"></i>Simpan Foto Profil
            </button>
        </form>
    </div>
</div>
