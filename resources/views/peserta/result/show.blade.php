@extends('layouts.app')

@section('title', 'Hasil Ujian — ' . $session->round->name)
@section('page-title', 'Hasil Ujian')

@push('styles')
<style>
/* ════════ HERO RESULT CARD ════════ */
.result-hero {
    background: linear-gradient(135deg, #16a34a 0%, #1db349 50%, #a5cf36 100%);
    border-radius: 28px;
    padding: 48px 32px 40px;
    margin-bottom: 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 16px 48px rgba(29,179,73,0.4);
}
.result-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 70% 20%, rgba(255,255,255,0.12) 0%, transparent 60%);
    pointer-events: none;
}
.result-hero .deco-circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    pointer-events: none;
}

/* ════════ GAUGE ════════ */
.gauge-wrapper { position: relative; width: 220px; height: 120px; margin: 0 auto 16px; }
.gauge-svg { width: 220px; height: 120px; overflow: visible; }
.gauge-bg   { fill: none; stroke: rgba(255,255,255,0.2); stroke-width: 18; stroke-linecap: round; }
.gauge-fill { fill: none; stroke: #fff; stroke-width: 18; stroke-linecap: round;
              filter: drop-shadow(0 0 8px rgba(255,255,255,0.6));
              transition: stroke-dashoffset 1.8s cubic-bezier(.4,0,.2,1); }
.gauge-needle {
    position: absolute; bottom: 0; left: 50%;
    width: 4px; height: 80px;
    background: linear-gradient(to top, rgba(255,255,255,0.9), rgba(255,255,255,0.3));
    border-radius: 2px;
    transform-origin: bottom center;
    transform: translateX(-50%) rotate(-90deg);
    transition: transform 1.8s cubic-bezier(.4,0,.2,1);
    box-shadow: 0 0 10px rgba(255,255,255,0.5);
}
.gauge-center-dot {
    position: absolute; bottom: -8px; left: 50%;
    width: 18px; height: 18px;
    background: #fff; border-radius: 50%;
    transform: translateX(-50%);
    box-shadow: 0 0 12px rgba(255,255,255,0.6);
}

/* ════════ SCORE DISPLAY ════════ */
.score-number {
    font-size: 72px; font-weight: 900; color: #fff; line-height: 1;
    text-shadow: 0 4px 20px rgba(0,0,0,0.15);
    letter-spacing: -2px;
}
.score-label-text {
    font-size: 11px; color: rgba(255,255,255,0.8); font-weight: 700;
    letter-spacing: 3px; margin-bottom: 4px;
}
.score-verdict {
    font-size: 18px; font-weight: 800; color: #fff; margin: 6px 0 4px;
}
.score-sub {
    font-size: 13px; color: rgba(255,255,255,0.75);
}

/* ════════ GREETING BADGE ════════ */
.greeting-badge {
    display: inline-flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.18); backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3); border-radius: 100px;
    padding: 10px 24px; margin-bottom: 28px;
    font-size: 14px; font-weight: 700; color: #fff;
}

/* ════════ STATUS BADGE ════════ */
.status-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3);
    border-radius: 100px; padding: 8px 20px;
    font-size: 13px; font-weight: 700; color: #fff; margin-top: 20px;
}

/* ════════ WATERMARK ════════ */
.result-watermark {
    display: block; text-align: center; margin-top: 20px;
    font-size: 12px; color: rgba(255,255,255,0.6); font-weight: 600;
    text-decoration: none; letter-spacing: 0.5px;
}
.result-watermark:hover { color: rgba(255,255,255,0.9); }
.result-watermark span { color: rgba(255,255,255,0.85); font-weight: 800; }

/* ════════ COUNFETTI PARTICLES ════════ */
@keyframes float-up {
    0%   { opacity:1; transform: translateY(0) scale(1) rotate(0deg); }
    100% { opacity:0; transform: translateY(-120px) scale(0.5) rotate(360deg); }
}
.confetti-particle {
    position: absolute; width: 8px; height: 8px; border-radius: 2px;
    animation: float-up 2s ease-out forwards;
    pointer-events: none;
}
</style>
@endpush

@section('content')
<a href="{{ route('peserta.dashboard') }}" class="btn btn-secondary btn-sm mb-6"><i class="fas fa-arrow-left"></i> Kembali</a>

@php
    $score       = (float) $session->total_score;
    $maxScore    = 100; // base max for gauge
    $pct         = min(100, max(0, $score / $maxScore * 100));
    $name        = $session->participant->user->name ?? 'Peserta';
    $firstName   = explode(' ', $name)[0];

    if ($score >= 90)      { $verdict = '🏆 Luar Biasa!';    $motivasi = 'Hasil sempurna! Kamu membuktikan bahwa kerja keras selalu terbayar.'; }
    elseif ($score >= 75)  { $verdict = '⭐ Sangat Bagus!';  $motivasi = 'Nilai yang membanggakan! Terus asah kemampuanmu untuk menjadi yang terbaik.'; }
    elseif ($score >= 60)  { $verdict = '👍 Bagus!';          $motivasi = 'Kamu sudah berada di jalur yang benar. Sedikit lagi menuju puncak!'; }
    elseif ($score >= 40)  { $verdict = '💪 Semangat!';       $motivasi = 'Masih banyak ruang untuk berkembang. Jadikan ini pelajaran berharga!'; }
    else                   { $verdict = '📚 Ayo Belajar!';    $motivasi = 'Jangan menyerah! Setiap kegagalan adalah awal dari kesuksesan.'; }

    // Gauge arc: half-circle, r=90
    $circumference = M_PI * 90; // semicircle
    $dashOffset    = $circumference * (1 - $pct / 100);
    $needleDeg     = -90 + ($pct / 100 * 180);
@endphp

{{-- ══════════ HERO SECTION ══════════ --}}
<div class="result-hero" id="resultHero">
    {{-- Decorative circles --}}
    <div class="deco-circle" style="top:-40px;right:-40px;width:160px;height:160px;"></div>
    <div class="deco-circle" style="bottom:-60px;left:-20px;width:200px;height:200px;"></div>
    <div class="deco-circle" style="top:20px;left:30px;width:40px;height:40px;"></div>

    {{-- Greeting --}}
    <div class="greeting-badge">
        <i class="fas fa-user-graduate"></i>
        Selamat, <strong>{{ $firstName }}</strong>! Hasil ujianmu sudah keluar 🎉
    </div>

    {{-- Gauge speedometer --}}
    <div class="gauge-wrapper" id="gaugeWrapper">
        <svg class="gauge-svg" viewBox="0 0 220 120">
            {{-- background arc (half circle) --}}
            <path class="gauge-bg"
                  d="M 20,110 A 90,90 0 0,1 200,110"
                  stroke-dasharray="{{ round(M_PI * 90, 2) }}"
                  stroke-dashoffset="0"/>
            {{-- colored fill arc --}}
            <path class="gauge-fill" id="gaugeFill"
                  d="M 20,110 A 90,90 0 0,1 200,110"
                  stroke-dasharray="{{ round(M_PI * 90, 2) }}"
                  stroke-dashoffset="{{ round(M_PI * 90, 2) }}"/>
            {{-- tick marks --}}
            @for($t = 0; $t <= 10; $t++)
                @php
                    $ang = M_PI * ($t / 10);
                    $x1  = 110 - 90 * cos($ang);
                    $y1  = 110 - 90 * sin($ang);
                    $x2  = 110 - 75 * cos($ang);
                    $y2  = 110 - 75 * sin($ang);
                @endphp
                <line x1="{{ round($x1,1) }}" y1="{{ round($y1,1) }}" x2="{{ round($x2,1) }}" y2="{{ round($y2,1) }}"
                      stroke="rgba(255,255,255,0.25)" stroke-width="{{ $t % 5 === 0 ? 2.5 : 1.2 }}"/>
            @endfor
        </svg>
        <div class="gauge-needle" id="gaugeNeedle" style="transform: translateX(-50%) rotate(-90deg);"></div>
        <div class="gauge-center-dot"></div>
    </div>

    {{-- Animated Score Number --}}
    <p class="score-label-text">TOTAL SKOR</p>
    <div class="score-number" id="scoreNumber">0</div>
    <div class="score-verdict">{{ $verdict }}</div>
    <p class="score-sub">{{ $motivasi }}</p>

    {{-- Status badge --}}
    @if($session->result_status === 'essay_pending')
        <div class="status-badge">
            <i class="fas fa-hourglass-half"></i> Skor ini belum final — Esai sedang dinilai
        </div>
    @elseif($session->result_status === 'final')
        <div class="status-badge">
            <i class="fas fa-check-circle"></i> Skor Final — Semua Penilaian Selesai
        </div>
    @endif

    {{-- Watermark --}}
    <a href="https://hvmdigital.id" target="_blank" class="result-watermark">
        Powered by <span>hvmdigital.id</span> &middot; Platform Ujian Online Terbaik
    </a>
</div>

{{-- ══════════ DETAIL CARDS ══════════ --}}
<div class="grid grid-2 mb-6">
    <div class="card">
        <h3 class="card-title" style="margin-bottom:16px;">Rincian Skor</h3>
        <table style="width:100%;font-size:13px;">
            <tr><td style="padding:8px 0;color:var(--color-text-secondary)">Pilihan Ganda</td><td style="text-align:right;font-weight:700;">{{ number_format($session->score_pg, 1) }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--color-text-secondary)">Esai</td><td style="text-align:right;font-weight:700;">{{ $session->result_status==='essay_pending' ? '(Menunggu)' : number_format($session->score_essay, 1) }}</td></tr>
            <tr style="border-top:1px solid var(--color-border)"><td style="padding:12px 0;color:var(--color-primary);font-weight:700;">Total</td><td style="text-align:right;font-weight:800;color:var(--color-primary);">{{ number_format($session->total_score, 1) }}</td></tr>
        </table>

        <div style="display:flex;gap:12px;margin-top:20px;">
            <div style="flex:1;text-align:center;padding:12px;background:rgba(22,163,74,0.08);border-radius:12px;">
                <div style="font-size:22px;font-weight:900;color:#16a34a;">{{ $session->correct_count }}</div>
                <div style="font-size:11px;color:var(--color-text-secondary);margin-top:2px;">Benar</div>
            </div>
            <div style="flex:1;text-align:center;padding:12px;background:rgba(220,38,38,0.08);border-radius:12px;">
                <div style="font-size:22px;font-weight:900;color:#dc2626;">{{ $session->wrong_count }}</div>
                <div style="font-size:11px;color:var(--color-text-secondary);margin-top:2px;">Salah</div>
            </div>
            <div style="flex:1;text-align:center;padding:12px;background:rgba(100,116,139,0.08);border-radius:12px;">
                <div style="font-size:22px;font-weight:900;color:#64748b;">{{ $session->unanswered_count }}</div>
                <div style="font-size:11px;color:var(--color-text-secondary);margin-top:2px;">Kosong</div>
            </div>
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #bbf7d0;border-radius:20px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#1db349,#a5cf36);padding:16px 20px;">
            <h3 style="font-size:14px;font-weight:800;color:#fff;margin:0;"><i class="fas fa-certificate" style="margin-right:6px;"></i>E-Sertifikat / Raport</h3>
        </div>
        <div style="padding:24px;">
        @if($session->certificate)
            <div style="text-align:center;padding:12px 0;">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#1db349,#a5cf36);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 6px 20px rgba(29,179,73,0.3);">
                    <i class="fas fa-award" style="font-size:28px;color:#fff;"></i>
                </div>
                <p style="font-size:13px;color:#15803d;font-weight:600;margin-bottom:16px;">Sertifikat / Raport Anda sudah siap!</p>
                <a href="{{ route('peserta.certificate.download', $session->certificate) }}" class="btn btn-primary" target="_blank" style="background:linear-gradient(135deg,#1db349,#a5cf36);border:none;box-shadow:0 4px 16px rgba(29,179,73,0.35);">
                    <i class="fas fa-download"></i> Unduh Sertifikat / Raport
                </a>
            </div>
        @else
            <div style="text-align:center;padding:12px 0;">
                <div style="width:56px;height:56px;background:#dcfce7;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="fas fa-award" style="font-size:24px;color:#86efac;"></i>
                </div>
                <p style="font-size:13px;color:#16a34a;font-weight:600;margin-bottom:4px;">Sertifikat / Raport belum tersedia</p>
                <p style="font-size:12px;color:#4ade80;margin-bottom:16px;">Akan muncul jika penyelenggara sudah mengirimkannya.</p>
                <a href="{{ route('peserta.events') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 20px;background:linear-gradient(135deg,#1db349,#a5cf36);color:#fff;border-radius:100px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 16px rgba(29,179,73,0.3);">
                    <i class="fas fa-search"></i> Lihat Event &amp; E-Raport
                </a>
            </div>
        @endif
        </div>
    </div>
</div>

@if($session->round->allow_review)
<div class="card">
    <div class="card-header"><h3 class="card-title">Review Jawaban</h3></div>

    @foreach($session->answers as $i => $answer)
    <div style="padding:20px;margin-bottom:16px;background:var(--color-surface-card);border-radius:16px;border:1px solid rgba(0,0,0,0.05);box-shadow:var(--shadow-sm);">
        <div class="flex justify-between items-start mb-4">
            <span style="font-size:12px;font-weight:700;color:var(--color-text-tertiary)">SOAL {{ $i+1 }}</span>
            @if($answer->question->type === 'multiple_choice')
                <span class="badge badge-{{ $answer->is_correct ? 'success' : 'danger' }}">
                    <i class="fas fa-{{ $answer->is_correct ? 'check' : 'times' }}"></i> {{ $answer->is_correct ? 'Benar' : 'Salah' }}
                </span>
            @else
                <span class="badge badge-{{ $answer->essay_status=='graded'?'success':'warning' }}">
                    {{ $answer->essay_status=='graded' ? 'Dinilai ('.$answer->score.')' : 'Menunggu Penilaian' }}
                </span>
            @endif
        </div>

        <p style="font-size:13px;font-weight:600;margin-bottom:16px;line-height:1.6">{{ $answer->question->content }}</p>

        @if($answer->question->type === 'multiple_choice')
            <div style="padding:12px;background:var(--color-surface-soft);border-radius:6px;font-size:12px;color:var(--color-text-primary);">
                <strong style="color:var(--color-text-primary);">Jawaban Anda:</strong><br>
                {{ $answer->selectedOption->content ?? '(Kosong)' }}
            </div>
        @else
            <div style="padding:12px;background:var(--color-surface-soft);border-radius:6px;font-size:12px;color:var(--color-text-primary);margin-bottom:12px;">
                <strong style="color:var(--color-text-primary);">Jawaban Anda:</strong><br>
                {{ $answer->essay_answer ?? '(Kosong)' }}
            </div>
            @if($answer->essay_feedback)
            <div style="padding:12px;background:rgba(200,169,81,0.1);border:1px solid rgba(200,169,81,0.2);border-radius:6px;font-size:12px;color:var(--color-accent);">
                <strong>Feedback Penilai:</strong><br>
                {{ $answer->essay_feedback }}
            </div>
            @endif
        @endif
    </div>
    @endforeach
</div>
@endif

@push('scripts')
<script>
(function() {
    const finalScore = {{ (float) $session->total_score }};
    const maxScore   = {{ $maxScore }};
    const pct        = Math.min(100, Math.max(0, finalScore / maxScore * 100));
    const circumference = Math.PI * 90;

    const scoreEl  = document.getElementById('scoreNumber');
    const fillEl   = document.getElementById('gaugeFill');
    const needleEl = document.getElementById('gaugeNeedle');

    // Start animation after short delay
    setTimeout(() => {
        // 1. Animate score counter
        const duration = 1800;
        const start    = performance.now();
        function animateCounter(now) {
            const elapsed = now - start;
            const progress = Math.min(1, elapsed / duration);
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = finalScore * eased;
            scoreEl.textContent = current.toFixed(1);
            if (progress < 1) requestAnimationFrame(animateCounter);
            else scoreEl.textContent = finalScore.toFixed(1);
        }
        requestAnimationFrame(animateCounter);

        // 2. Animate gauge arc
        const targetOffset = circumference * (1 - pct / 100);
        fillEl.style.strokeDashoffset = targetOffset;

        // 3. Animate needle: -90deg (left) → -90 + pct*1.8 deg
        const needleDeg = -90 + (pct / 100 * 180);
        needleEl.style.transform = `translateX(-50%) rotate(${needleDeg}deg)`;

        // 4. Confetti burst for high scores
        if (finalScore >= 75) {
            const hero   = document.getElementById('resultHero');
            const colors = ['#fff', '#a5cf36', '#fbbf24', '#34d399', '#60a5fa'];
            for (let i = 0; i < 30; i++) {
                setTimeout(() => {
                    const p  = document.createElement('div');
                    p.className = 'confetti-particle';
                    p.style.cssText = `
                        left: ${20 + Math.random() * 60}%;
                        bottom: ${10 + Math.random() * 30}%;
                        background: ${colors[Math.floor(Math.random() * colors.length)]};
                        border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
                        animation-delay: ${Math.random() * 0.5}s;
                        animation-duration: ${1.2 + Math.random() * 1}s;
                    `;
                    hero.appendChild(p);
                    setTimeout(() => p.remove(), 2500);
                }, i * 60);
            }
        }
    }, 300);
})();
</script>
@endpush

@endsection
