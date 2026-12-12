@extends('layouts.app')

@section('title', 'Hasil Ujian - ' . $session->round->name)
@section('page-title', 'Hasil Ujian')

@push('styles')
    <style>
        /* ═══ RESET & BASE ═══ */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        /* ═══ HERO ═══ */
        .rh-hero {
            background: linear-gradient(145deg, #15803d 0%, #1db349 45%, #84cc16 100%);
            border-radius: 24px;
            padding: 36px 20px 28px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(21, 128, 61, .35);
        }

        .rh-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 75% 15%, rgba(255, 255, 255, .12) 0%, transparent 55%);
            pointer-events: none;
        }

        .rh-deco {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            pointer-events: none;
        }

        /* ═══ GREETING ═══ */
        .rh-greeting {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 100px;
            padding: 7px 14px;
            margin-bottom: 20px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            position: relative;
            z-index: 1;
            white-space: nowrap;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ═══ GAUGE ═══ */
        .rh-gauge-wrap {
            position: relative;
            width: 200px;
            height: 108px;
            margin: 0 auto 20px;
        }

        .rh-gauge-svg {
            width: 200px;
            height: 108px;
            overflow: visible;
        }

        .rh-gauge-bg {
            fill: none;
            stroke: rgba(255, 255, 255, .2);
            stroke-width: 16;
            stroke-linecap: round;
        }

        .rh-gauge-fill {
            fill: none;
            stroke: #fff;
            stroke-width: 16;
            stroke-linecap: round;
            filter: drop-shadow(0 0 6px rgba(255, 255, 255, .55));
            transition: stroke-dashoffset 1.8s cubic-bezier(.4, 0, .2, 1);
        }

        .rh-needle {
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 3px;
            height: 72px;
            background: linear-gradient(to top, rgba(255, 255, 255, .9), rgba(255, 255, 255, .2));
            border-radius: 2px;
            transform-origin: bottom center;
            transform: translateX(-50%) rotate(-90deg);
            transition: transform 1.8s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 0 0 8px rgba(255, 255, 255, .45);
        }

        .rh-needle-dot {
            position: absolute;
            bottom: -7px;
            left: 50%;
            width: 16px;
            height: 16px;
            background: #fff;
            border-radius: 50%;
            transform: translateX(-50%);
            box-shadow: 0 0 10px rgba(255, 255, 255, .5);
        }

        /* ═══ SCORE ═══ */
        .rh-score-label {
            font-size: 10px;
            color: rgba(255, 255, 255, .75);
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 2px;
            position: relative;
            z-index: 1;
        }

        .rh-score-num {
            font-size: 64px;
            font-weight: 900;
            color: #fff;
            line-height: 1;
            letter-spacing: -2px;
            text-shadow: 0 4px 16px rgba(0, 0, 0, .12);
            position: relative;
            z-index: 1;
        }

        .rh-verdict {
            font-size: 16px;
            font-weight: 800;
            color: #fff;
            margin: 8px 0 4px;
            position: relative;
            z-index: 1;
        }

        .rh-motivasi {
            font-size: 12px;
            color: rgba(255, 255, 255, .78);
            line-height: 1.5;
            max-width: 300px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ═══ STATUS BADGE ═══ */
        .rh-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 100px;
            padding: 7px 18px;
            margin-top: 16px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        /* ═══ WATERMARK ═══ */
        .rh-watermark {
            display: block;
            margin-top: 16px;
            font-size: 11px;
            color: rgba(255, 255, 255, .55);
            font-weight: 600;
            text-decoration: none;
            letter-spacing: .4px;
            position: relative;
            z-index: 1;
            transition: color .2s;
        }

        .rh-watermark:hover {
            color: rgba(255, 255, 255, .9);
        }

        .rh-watermark strong {
            color: rgba(255, 255, 255, .85);
        }

        /* ═══ STAT BARS ═══ */
        .rh-stat {
            flex: 1;
            text-align: center;
            padding: 12px 8px;
            border-radius: 12px;
        }

        .rh-stat-num {
            font-size: 24px;
            font-weight: 900;
            line-height: 1;
        }

        .rh-stat-lbl {
            font-size: 10px;
            color: var(--color-text-secondary);
            margin-top: 3px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* ═══ CONFETTI ═══ */
        @keyframes rh-float {
            0% {
                opacity: 1;
                transform: translateY(0) rotate(0deg) scale(1)
            }

            100% {
                opacity: 0;
                transform: translateY(-110px) rotate(360deg) scale(.4)
            }
        }

        .rh-confetti {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 2px;
            animation: rh-float 1.8s ease-out forwards;
            pointer-events: none;
        }

        /* ═══ MOBILE ═══ */
        @media (max-width: 640px) {
            .rh-hero {
                padding: 28px 16px 22px;
                border-radius: 18px;
            }

            .rh-hero {
                padding: 24px 14px 20px;
                border-radius: 16px;
            }

            .rh-score-num {
                font-size: 48px;
            }

            .rh-gauge-wrap {
                width: 170px;
                height: 92px;
            }

            .rh-gauge-svg {
                width: 170px;
                height: 92px;
            }

            .rh-verdict {
                font-size: 13px;
            }

            .rh-motivasi {
                font-size: 11px;
            }

            .rh-greeting {
                font-size: 11px;
                padding: 6px 12px;
                margin-bottom: 16px;
            }

            .grid-2-result {
                grid-template-columns: 1fr !important;
            }
        }

        /* ═══ DOWNLOAD BUTTON ═══ */
        .rh-dl-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 100px;
            background: linear-gradient(135deg, #15803d, #1db349);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(21, 128, 61, .35);
            transition: transform .15s, box-shadow .15s;
            text-decoration: none;
            margin: 0 auto 24px;
            display: flex;
            width: fit-content;
        }

        .rh-dl-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(21, 128, 61, .4);
        }

        .rh-dl-btn:active {
            transform: translateY(0);
        }

        .rh-dl-btn.loading {
            opacity: .75;
            cursor: wait;
        }

        /* ═══ HIDDEN SHARE CARD (for html2canvas) ═══ */
        #rhShareCard {
            position: fixed;
            left: -9999px;
            top: 0;
            z-index: -1;
            width: 640px;
            height: 360px;
            background: linear-gradient(145deg, #15803d 0%, #1db349 45%, #84cc16 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }
    </style>
@endpush

@section('content')

    @php
        $score = (float) $session->total_score;
        $maxScore = 100;
        $pct = min(100, max(0, $score / $maxScore * 100));
        $name = $session->participant->user->name ?? 'Peserta';
        $firstName = explode(' ', $name)[0];
        $circ = round(M_PI * 82, 3); // semicircle r=82

        if ($score >= 90) {
            $verdict = 'Luar Biasa!';
            $sub = 'Hasil sempurna! Kamu membuktikan kerja keras selalu terbayar.';
            $icon = 'trophy';
        } elseif ($score >= 75) {
            $verdict = 'Sangat Bagus!';
            $sub = 'Nilai membanggakan! Terus asah kemampuanmu menuju yang terbaik.';
            $icon = 'star';
        } elseif ($score >= 60) {
            $verdict = 'Bagus!';
            $sub = 'Kamu sudah di jalur yang benar. Sedikit lagi menuju puncak!';
            $icon = 'thumbsup';
        } elseif ($score >= 40) {
            $verdict = 'Semangat!';
            $sub = 'Masih banyak ruang berkembang. Jadikan ini pelajaran berharga!';
            $icon = 'muscle';
        } else {
            $verdict = 'Ayo Belajar!';
            $sub = 'Jangan menyerah! Setiap langkah kecil membawa kamu lebih maju.';
            $icon = 'book';
        }
    @endphp

    {{-- Back button --}}
    <a href="{{ route('peserta.dashboard') }}" class="btn btn-secondary btn-sm mb-6">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
            style="vertical-align:middle;margin-right:4px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>

    {{-- ══════════ HERO ══════════ --}}
    <div class="rh-hero" id="rhHero">
        <div class="rh-deco" style="top:-40px;right:-40px;width:150px;height:150px;"></div>
        <div class="rh-deco" style="bottom:-55px;left:-20px;width:190px;height:190px;"></div>
        <div class="rh-deco" style="top:16px;left:24px;width:36px;height:36px;"></div>

        {{-- Greeting --}}
        <div class="rh-greeting">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            Selamat, <strong>{{ $firstName }}</strong>! Hasil ujianmu sudah keluar
        </div>

        {{-- Speedometer --}}
        <div class="rh-gauge-wrap">
            <svg class="rh-gauge-svg" viewBox="0 0 200 108">
                <path class="rh-gauge-bg" d="M 18,104 A 82,82 0 0,1 182,104" stroke-dasharray="{{ $circ }}"
                    stroke-dashoffset="0" />
                <path class="rh-gauge-fill" id="rhGaugeFill" d="M 18,104 A 82,82 0 0,1 182,104"
                    stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $circ }}" />
                @for($t = 0; $t <= 10; $t++)
                    @php
                        $ang = M_PI * ($t / 10);
                        $x1 = 100 - 82 * cos($ang);
                        $y1 = 104 - 82 * sin($ang);
                        $x2 = 100 - 70 * cos($ang);
                        $y2 = 104 - 70 * sin($ang);
                    @endphp
                    <line x1="{{ round($x1, 1) }}" y1="{{ round($y1, 1) }}" x2="{{ round($x2, 1) }}" y2="{{ round($y2, 1) }}"
                        stroke="rgba(255,255,255,.22)" stroke-width="{{ $t % 5 === 0 ? 2 : 1 }}" />
                @endfor
                {{-- score range labels --}}
                <text x="16" y="104" fill="rgba(255,255,255,.55)" font-size="9" text-anchor="middle">0</text>
                <text x="100" y="22" fill="rgba(255,255,255,.55)" font-size="9" text-anchor="middle">50</text>
                <text x="184" y="104" fill="rgba(255,255,255,.55)" font-size="9" text-anchor="middle">100</text>
            </svg>
            <div class="rh-needle" id="rhNeedle"></div>
            <div class="rh-needle-dot"></div>
        </div>

        {{-- Score --}}
        <p class="rh-score-label">TOTAL SKOR</p>
        <div class="rh-score-num" id="rhScoreNum">0</div>

        {{-- Verdict with SVG icon --}}
        <div class="rh-verdict" style="display:inline-flex;align-items:center;gap:8px;justify-content:center;">
            @if($icon === 'trophy')
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 15.5h.01M8 21h8a2 2 0 002-2v-1a2 2 0 00-2-2H8a2 2 0 00-2 2v1a2 2 0 002 2zM12 15.5V12m-4-7.5V3h8v1.5M4 4.5h2M18 4.5h2M6 4.5a6 6 0 0012 0" />
                </svg>
            @elseif($icon === 'star')
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                </svg>
            @elseif($icon === 'thumbsup')
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                </svg>
            @elseif($icon === 'muscle')
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            @else
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            @endif
            {{ $verdict }}
        </div>
        <p class="rh-motivasi">{{ $sub }}</p>

        {{-- Status --}}
        @if($session->result_status === 'essay_pending')
            <div class="rh-status">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Skor belum final — Esai sedang dinilai
            </div>
        @elseif($session->result_status === 'final')
            <div class="rh-status">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Skor Final — Semua Penilaian Selesai
            </div>
        @endif

        {{-- Watermark --}}
        <a href="https://hvmdigital.id" target="_blank" rel="noopener" class="rh-watermark">
            Powered by <strong>hvmdigital.id</strong> &middot;
        </a>
    </div>

    {{-- ══════════ SHARE SOCIAL MEDIA ══════════ --}}
    @php
        $shareUrl = route('leaderboard.public', $session->round->event->slug);
        $shareText = "Lihat skor dan peringkat saya di kompetisi " . $session->round->event->name . "! 🏆";
        $waLink = "https://api.whatsapp.com/send?text=" . urlencode($shareText . "\n" . $shareUrl);
        $fbLink = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($shareUrl);
        $twLink = "https://twitter.com/intent/tweet?url=" . urlencode($shareUrl) . "&text=" . urlencode($shareText);
    @endphp
    <div style="text-align:center;margin-bottom:20px;">
        <p style="font-size:12px;color:var(--color-text-tertiary);font-weight:700;margin-bottom:12px;text-transform:uppercase;letter-spacing:1px;">Bagikan Peringkat Anda</p>
        <div style="display:flex;align-items:center;justify-content:center;gap:12px;">
            <a href="{{ $waLink }}" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:12px;background:#25D366;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;text-decoration:none;box-shadow:0 4px 12px rgba(37,211,102,0.3);transition:0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="{{ $fbLink }}" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:12px;background:#1877F2;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;text-decoration:none;box-shadow:0 4px 12px rgba(24,119,242,0.3);transition:0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="{{ $twLink }}" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:12px;background:#000000;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;text-decoration:none;box-shadow:0 4px 12px rgba(0,0,0,0.3);transition:0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <i class="fab fa-x-twitter"></i>
            </a>
            <button onclick="copyShareLink('{{ $shareUrl }}')" style="width:44px;height:44px;border-radius:12px;background:var(--color-surface);color:var(--color-text-secondary);border:1px solid var(--color-border);display:flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.05);transition:0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.color='var(--color-primary)';" onmouseout="this.style.transform=''; this.style.color='var(--color-text-secondary)';">
                <i class="fas fa-link"></i>
            </button>
        </div>
    </div>

    {{-- ══════════ SHARE CARD (hidden, for capture) ══════════ --}}
    <div id="rhShareCard">
        {{-- bg deco --}}
        <div
            style="position:absolute;top:-50px;right:-50px;width:200px;height:200px;background:rgba(255,255,255,.07);border-radius:50%;">
        </div>
        <div
            style="position:absolute;bottom:-70px;left:-30px;width:240px;height:240px;background:rgba(255,255,255,.05);border-radius:50%;">
        </div>
        <div
            style="position:absolute;inset:0;background:radial-gradient(ellipse at 75% 15%, rgba(255,255,255,.12) 0%, transparent 55%);">
        </div>

        {{-- Event & Round --}}
        <p
            style="position:relative;font-size:10px;color:rgba(255,255,255,.65);font-weight:700;letter-spacing:3px;margin:0 0 2px;">
            BABAK</p>
        <p style="position:relative;font-size:17px;font-weight:900;color:#fff;margin:0 0 2px;">{{ $session->round->name }}
        </p>
        <p style="position:relative;font-size:11px;color:rgba(255,255,255,.65);margin:0 0 18px;">
            {{ $session->round->event->name }}</p>

        {{-- Gauge SVG (static, at final position) --}}
        @php
            $sharePct = min(100, max(0, (float) $session->total_score / 100 * 100));
            $shareCirc = round(M_PI * 72, 3);
            $shareOffset = round($shareCirc * (1 - $sharePct / 100), 3);
        @endphp
        <div style="position:relative;width:175px;height:95px;margin:0 auto 10px;">
            <svg width="175" height="95" viewBox="0 0 175 95" style="overflow:visible;">
                <path fill="none" stroke="rgba(255,255,255,.2)" stroke-width="14" stroke-linecap="round"
                    stroke-dasharray="{{ $shareCirc }}" stroke-dashoffset="0" d="M 15,91 A 72,72 0 0,1 160,91" />
                <path fill="none" stroke="#fff" stroke-width="14" stroke-linecap="round" stroke-dasharray="{{ $shareCirc }}"
                    stroke-dashoffset="{{ $shareOffset }}" d="M 15,91 A 72,72 0 0,1 160,91"
                    style="filter:drop-shadow(0 0 5px rgba(255,255,255,.5))" />
                <text x="13" y="91" fill="rgba(255,255,255,.5)" font-size="8" text-anchor="middle">0</text>
                <text x="87" y="18" fill="rgba(255,255,255,.5)" font-size="8" text-anchor="middle">50</text>
                <text x="162" y="91" fill="rgba(255,255,255,.5)" font-size="8" text-anchor="middle">100</text>
            </svg>
            {{-- Needle at final angle --}}
            @php $shareNeedleDeg = -90 + ($sharePct / 100 * 180); @endphp
            <div
                style="position:absolute;bottom:0;left:50%;width:3px;height:65px;background:linear-gradient(to top,rgba(255,255,255,.9),rgba(255,255,255,.2));border-radius:2px;transform-origin:bottom center;transform:translateX(-50%) rotate({{ $shareNeedleDeg }}deg);">
            </div>
            <div
                style="position:absolute;bottom:-6px;left:50%;width:14px;height:14px;background:#fff;border-radius:50%;transform:translateX(-50%);">
            </div>
        </div>

        {{-- Score & Name --}}
        <p
            style="position:relative;font-size:9px;color:rgba(255,255,255,.7);font-weight:700;letter-spacing:3px;margin:0 0 2px;">
            TOTAL SKOR</p>
        <p
            style="position:relative;font-size:58px;font-weight:900;color:#fff;line-height:1;letter-spacing:-2px;margin:0 0 6px;text-shadow:0 4px 16px rgba(0,0,0,.12);">
            {{ number_format($session->total_score, 1) }}</p>
        <p style="position:relative;font-size:14px;font-weight:800;color:#fff;margin:0 0 2px;">{{ $verdict }}</p>
        <p
            style="position:relative;font-size:10px;color:rgba(255,255,255,.7);margin:0 0 14px;max-width:320px;text-align:center;line-height:1.5;">
            {{ $sub }}</p>

        {{-- Peserta name --}}
        <div
            style="position:relative;display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.28);border-radius:100px;padding:6px 16px;font-size:11px;font-weight:700;color:#fff;margin-bottom:10px;">
            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            {{ $session->participant->user->name ?? 'Peserta' }}
        </div>

        {{-- Watermark --}}
        <p
            style="position:absolute;bottom:12px;right:18px;font-size:9px;color:rgba(255,255,255,.5);font-weight:600;margin:0;">
            hvmdigital.id</p>
    </div>

    {{-- ══════════ DETAIL CARDS ══════════ --}}
    <div class="grid grid-2 grid-2-result mb-6">
        {{-- Score Breakdown --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom:16px;">Rincian Skor</h3>
            <table style="width:100%;font-size:13px;border-collapse:collapse;">
                <tr>
                    <td style="padding:10px 0;color:var(--color-text-secondary);">Pilihan Ganda</td>
                    <td style="text-align:right;font-weight:700;font-size:15px;">{{ number_format($session->score_pg, 1) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 0;color:var(--color-text-secondary);">Esai</td>
                    <td style="text-align:right;font-weight:700;font-size:15px;">
                        {{ $session->result_status === 'essay_pending' ? '—' : number_format($session->score_essay, 1) }}
                    </td>
                </tr>
                <tr style="border-top:2px solid var(--color-border)">
                    <td style="padding:12px 0;color:var(--color-primary);font-weight:800;">Total</td>
                    <td style="text-align:right;font-weight:900;font-size:18px;color:var(--color-primary);">
                        {{ number_format($session->total_score, 1) }}</td>
                </tr>
            </table>

            {{-- Stat bars --}}
            <div style="display:flex;gap:10px;margin-top:18px;">
                <div class="rh-stat" style="background:rgba(22,163,74,.08);">
                    <div class="rh-stat-num" style="color:#16a34a;">{{ $session->correct_count }}</div>
                    <div class="rh-stat-lbl">Benar</div>
                </div>
                <div class="rh-stat" style="background:rgba(220,38,38,.08);">
                    <div class="rh-stat-num" style="color:#dc2626;">{{ $session->wrong_count }}</div>
                    <div class="rh-stat-lbl">Salah</div>
                </div>
                <div class="rh-stat" style="background:rgba(100,116,139,.08);">
                    <div class="rh-stat-num" style="color:#64748b;">{{ $session->unanswered_count }}</div>
                    <div class="rh-stat-lbl">Kosong</div>
                </div>
            </div>
        </div>

        {{-- Certificate --}}
        <div
            style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #bbf7d0;border-radius:20px;overflow:hidden;">
            <div
                style="background:linear-gradient(135deg,#1db349,#a5cf36);padding:14px 18px;display:flex;align-items:center;gap:8px;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
                <h3 style="font-size:13px;font-weight:800;color:#fff;margin:0;">E-Sertifikat / Raport</h3>
            </div>
            <div style="padding:22px;text-align:center;">
                @if($session->certificate)
                    <div
                        style="width:56px;height:56px;background:linear-gradient(135deg,#1db349,#a5cf36);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 6px 18px rgba(29,179,73,.3);">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                    </div>
                    <p style="font-size:13px;color:#15803d;font-weight:600;margin-bottom:14px;">Sertifikat / Raport Anda sudah
                        siap!</p>
                    <a href="{{ route('peserta.certificate.download', $session->certificate) }}" class="btn btn-primary"
                        target="_blank"
                        style="background:linear-gradient(135deg,#1db349,#a5cf36);border:none;box-shadow:0 4px 14px rgba(29,179,73,.35);">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                            style="vertical-align:middle;margin-right:4px;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Sertifikat
                    </a>
                @else
                    <div
                        style="width:52px;height:52px;background:#dcfce7;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#86efac" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                    </div>
                    <p style="font-size:13px;color:#16a34a;font-weight:600;margin-bottom:4px;">Sertifikat belum tersedia</p>
                    <p style="font-size:11px;color:#4ade80;margin-bottom:14px;">Akan muncul jika penyelenggara sudah
                        mengirimkannya.</p>
                    <a href="{{ route('peserta.events') }}"
                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:linear-gradient(135deg,#1db349,#a5cf36);color:#fff;border-radius:100px;font-size:12px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(29,179,73,.3);">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Lihat Event &amp; E-Raport
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ══════════ REVIEW ══════════ --}}
    @if($session->round->allow_review)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Review Jawaban</h3>
            </div>

            @foreach($session->answers as $i => $answer)
                <div
                    style="padding:16px;margin-bottom:12px;background:var(--color-surface-card);border-radius:14px;border:1px solid rgba(0,0,0,0.05);box-shadow:var(--shadow-sm);">
                    <div class="flex justify-between items-start mb-3">
                        <span style="font-size:11px;font-weight:700;color:var(--color-text-tertiary);">SOAL {{ $i + 1 }}</span>
                        @if($answer->question->type === 'multiple_choice')
                            <span
                                class="badge badge-{{ $answer->is_correct ? 'success' : ($answer->selected_option_id ? 'danger' : 'secondary') }}">
                                @if($answer->is_correct)
                                    <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg> Benar
                                @elseif($answer->selected_option_id)
                                    <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg> Salah
                                @else
                                    <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                                    </svg> Kosong
                                @endif
                            </span>
                        @else
                            <span class="badge badge-{{ $answer->essay_status === 'graded' ? 'success' : 'warning' }}">
                                {{ $answer->essay_status === 'graded' ? 'Dinilai (' . $answer->score . ')' : 'Menunggu Penilaian' }}
                            </span>
                        @endif
                    </div>

                    <p style="font-size:13px;font-weight:600;margin-bottom:12px;line-height:1.6;">{{ $answer->question->content }}
                    </p>

                    @if($answer->question->type === 'multiple_choice')
                        <div style="padding:10px 12px;background:var(--color-surface-soft);border-radius:8px;font-size:12px;">
                            <span style="color:var(--color-text-tertiary);font-weight:600;">Jawaban Anda:</span>
                            <span style="margin-left:6px;">{{ $answer->selectedOption->content ?? '(Kosong)' }}</span>
                        </div>
                    @else
                        <div
                            style="padding:10px 12px;background:var(--color-surface-soft);border-radius:8px;font-size:12px;margin-bottom:8px;">
                            <span style="color:var(--color-text-tertiary);font-weight:600;">Jawaban Anda:</span><br>
                            <span style="display:block;margin-top:4px;line-height:1.6;">{{ $answer->essay_answer ?? '(Kosong)' }}</span>
                        </div>
                        @if($answer->essay_feedback)
                            <div
                                style="padding:10px 12px;background:rgba(200,169,81,.08);border:1px solid rgba(200,169,81,.2);border-radius:8px;font-size:12px;">
                                <span style="color:var(--color-accent);font-weight:600;">Feedback Penilai:</span><br>
                                <span style="display:block;margin-top:4px;line-height:1.6;">{{ $answer->essay_feedback }}</span>
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @push('scripts')
        <script>
            (function () {
                const finalScore = {{ (float) $session->total_score }};
                const maxScore = {{ $maxScore }};
                const pct = Math.min(100, Math.max(0, finalScore / maxScore * 100));
                const circ = Math.PI * 82;
                const scoreEl = document.getElementById('rhScoreNum');
                const fillEl = document.getElementById('rhGaugeFill');
                const needleEl = document.getElementById('rhNeedle');

                setTimeout(function () {
                    // Counter animation
                    var start = null;
                    var duration = 1800;
                    function step(ts) {
                        if (!start) start = ts;
                        var prog = Math.min(1, (ts - start) / duration);
                        var eased = 1 - Math.pow(1 - prog, 3);
                        scoreEl.textContent = (finalScore * eased).toFixed(1);
                        if (prog < 1) requestAnimationFrame(step);
                        else scoreEl.textContent = finalScore.toFixed(1);
                    }
                    requestAnimationFrame(step);

                    // Gauge arc
                    fillEl.style.strokeDashoffset = circ * (1 - pct / 100);

                    // Needle
                    var deg = -90 + (pct / 100 * 180);
                    needleEl.style.transform = 'translateX(-50%) rotate(' + deg + 'deg)';

                    // Confetti for high scores
                    if (finalScore >= 75) {
                        var hero = document.getElementById('rhHero');
                        var colors = ['#fff', '#a5cf36', '#fbbf24', '#34d399', '#60a5fa', '#f472b6'];
                        for (var i = 0; i < 25; i++) {
                            (function (idx) {
                                setTimeout(function () {
                                    var p = document.createElement('div');
                                    p.className = 'rh-confetti';
                                    p.style.cssText = [
                                        'left:' + (15 + Math.random() * 70) + '%',
                                        'bottom:' + (8 + Math.random() * 28) + '%',
                                        'background:' + colors[Math.floor(Math.random() * colors.length)],
                                        'border-radius:' + (Math.random() > .5 ? '50%' : '3px'),
                                        'animation-delay:' + (Math.random() * .4) + 's',
                                        'animation-duration:' + (1.2 + Math.random() * .9) + 's'
                                    ].join(';');
                                    hero.appendChild(p);
                                    setTimeout(function () { p.remove(); }, 2400);
                                }, idx * 55);
                            })(i);
                        }
                    }
                }, 350);
            })();

        </script>
    @endpush

    {{-- ══════════ CUSTOM TOAST NOTIFICATION ══════════ --}}
    <div id="rhToast" style="display:none;position:fixed;bottom:28px;left:50%;transform:translateX(-50%);z-index:9999;min-width:260px;max-width:90vw;">
        <div style="background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.18),0 4px 16px rgba(21,128,61,0.12);border:1px solid rgba(21,128,61,0.1);padding:16px 20px;display:flex;align-items:center;gap:14px;">
            {{-- Logo --}}
            @php $toastLogo = \App\Models\WebSetting::get('site_logo'); @endphp
            <div style="width:40px;height:40px;flex-shrink:0;border-radius:12px;overflow:hidden;background:linear-gradient(135deg,#15803d,#1db349);display:flex;align-items:center;justify-content:center;">
                @if($toastLogo)
                    <img src="{{ asset('storage/' . $toastLogo) }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;padding:4px;">
                @else
                    <i class="fas fa-check" style="color:#fff;font-size:18px;"></i>
                @endif
            </div>
            {{-- Text --}}
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:800;color:#0f172a;margin-bottom:2px;" id="rhToastTitle">Link Disalin!</div>
                <div style="font-size:12px;color:#64748b;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" id="rhToastMsg">Link berhasil disalin ke clipboard</div>
            </div>
            {{-- Icon check --}}
            <div style="width:32px;height:32px;flex-shrink:0;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-check" style="color:#16a34a;font-size:13px;"></i>
            </div>
        </div>
        {{-- Progress bar --}}
        <div id="rhToastBar" style="height:3px;background:linear-gradient(90deg,#15803d,#84cc16);border-radius:0 0 4px 4px;margin:0 4px;transform-origin:left;animation:none;"></div>
    </div>

    <style>
    @keyframes rhToastIn {
        from { opacity:0; transform:translateX(-50%) translateY(16px); }
        to   { opacity:1; transform:translateX(-50%) translateY(0); }
    }
    @keyframes rhToastOut {
        from { opacity:1; transform:translateX(-50%) translateY(0); }
        to   { opacity:0; transform:translateX(-50%) translateY(10px); }
    }
    @keyframes rhBarShrink {
        from { width:100%; }
        to   { width:0%; }
    }
    </style>

    <script>
    function showToast(title, msg) {
        var toast = document.getElementById('rhToast');
        var bar   = document.getElementById('rhToastBar');
        document.getElementById('rhToastTitle').textContent = title || 'Berhasil!';
        document.getElementById('rhToastMsg').textContent   = msg   || '';
        toast.style.display = 'block';
        toast.style.animation = 'rhToastIn .35s cubic-bezier(.34,1.56,.64,1) forwards';
        bar.style.animation = 'none';
        bar.style.width = '100%';
        // force reflow
        void bar.offsetWidth;
        bar.style.animation = 'rhBarShrink 2.8s linear forwards';
        clearTimeout(window._rhToastTimer);
        window._rhToastTimer = setTimeout(function() {
            toast.style.animation = 'rhToastOut .3s ease forwards';
            setTimeout(function() { toast.style.display='none'; }, 300);
        }, 2800);
    }
    function copyShareLink(url) {
        navigator.clipboard.writeText(url).then(function() {
            showToast('Link Disalin!', url.length > 42 ? url.substring(0, 42) + '...' : url);
        }).catch(function() {
            // Fallback for older browsers
            var ta = document.createElement('textarea');
            ta.value = url; ta.style.position='fixed'; ta.style.opacity='0';
            document.body.appendChild(ta); ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            showToast('Link Disalin!', 'Link berhasil disalin ke clipboard');
        });
    }
    </script>

@endsection
