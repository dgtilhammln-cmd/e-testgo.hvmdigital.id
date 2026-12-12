@extends('layouts.app')
@section('title', 'Tutorial Penggunaan Platform')
@section('page-title', 'Panduan E-TestGo')
@section('content')

{{-- Page Header (match event & statistik pages) --}}
<div class="mobile-stack" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px;">
    <div>
        <h1 class="tut-page-title" style="font-size:26px;font-weight:900;color:var(--color-text-primary);letter-spacing:-.5px;margin-bottom:4px;">Panduan E-TestGo</h1>
        <p style="font-size:13px;color:var(--color-text-tertiary);margin:0;">5 langkah ringkas mempersiapkan dan menyelenggarakan ujian dengan lancar.</p>
    </div>
</div>

<div class="tut-card">
    <div class="tut-steps">
        {{-- Step 1 --}}
        <div class="tut-step">
            <div class="tut-num">1</div>
            <div class="tut-body">
                <div class="tut-head">
                    <h3>Lengkapi Profil Instansi</h3>
                    <span class="tut-tag"><i class="fas fa-id-card"></i> Profil</span>
                </div>
                <p>Lengkapi data instansi, foto/logo profil, dan Penanggung Jawab (PIC) di menu Pengaturan untuk ditampilkan pada E-Sertifikat dan E-Raport.</p>
                <a href="{{ route('organizer.settings.index') }}" class="tut-link">Ke Pengaturan <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        {{-- Step 2 --}}
        <div class="tut-step">
            <div class="tut-num">2</div>
            <div class="tut-body">
                <div class="tut-head">
                    <h3>Buat Event Ujian</h3>
                    <span class="tut-tag"><i class="fas fa-calendar-plus"></i> Event</span>
                </div>
                <p>Buka menu <b>Event & Babak</b> lalu klik <b>Buat Event</b>. Isi nama event, deskripsi, jadwal, dan sistem penilaian.</p>
                <a href="{{ route('organizer.events.index') }}" class="tut-link">Buat Event <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        {{-- Step 3 --}}
        <div class="tut-step">
            <div class="tut-num">3</div>
            <div class="tut-body">
                <div class="tut-head">
                    <h3>Tambah Babak &amp; Soal</h3>
                    <span class="tut-tag"><i class="fas fa-layer-group"></i> Babak</span>
                </div>
                <p>Masuk ke detail Event, tambahkan Babak (misal: Penyisihan), lalu impor soal dari Excel/Word atau buat soal secara manual.</p>
            </div>
        </div>

        {{-- Step 4 --}}
        <div class="tut-step">
            <div class="tut-num">4</div>
            <div class="tut-body">
                <div class="tut-head">
                    <h3>Import Peserta</h3>
                    <span class="tut-tag"><i class="fas fa-users"></i> Peserta</span>
                </div>
                <p>Di detail Event, buka tab <b>Peserta</b> dan gunakan template Excel yang tersedia untuk mengimpor akun peserta secara massal.</p>
            </div>
        </div>

        {{-- Step 5 --}}
        <div class="tut-step">
            <div class="tut-num">5</div>
            <div class="tut-body">
                <div class="tut-head">
                    <h3>Mulai Ujian &amp; Pantau</h3>
                    <span class="tut-tag"><i class="fas fa-play-circle"></i> Live</span>
                </div>
                <p>Aktifkan status Babak agar peserta dapat mengerjakan soal, lalu pantau hasil realtime di <b>Leaderboard</b> atau <b>Statistik</b>.</p>
                <a href="{{ route('organizer.leaderboard') }}" class="tut-link">Lihat Leaderboard <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<style>
    .tut-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 18px;
        padding: 18px;
        box-shadow: var(--shadow-sm);
    }
    .tut-steps {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .tut-step {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 14px;
        background: var(--color-surface-soft);
        border: 1px solid var(--color-border);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .tut-step:hover {
        background: #fff;
        border-color: rgba(29, 179, 73, 0.35);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
    }
    .tut-num {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(29, 179, 73, 0.12);
        color: var(--color-primary);
        border: 1px solid rgba(29, 179, 73, 0.22);
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .tut-body {
        flex: 1;
        min-width: 0;
    }
    .tut-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }
    .tut-head h3 {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
        color: var(--color-text-primary);
        line-height: 1.35;
    }
    .tut-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        color: var(--color-primary);
        background: rgba(29, 179, 73, 0.08);
        padding: 3px 9px;
        border-radius: 100px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .tut-body p {
        margin: 0;
        font-size: 13px;
        color: var(--color-text-secondary);
        line-height: 1.55;
    }
    .tut-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 9px;
        font-size: 12px;
        font-weight: 700;
        color: var(--color-primary);
        text-decoration: none;
        background: rgba(29, 179, 73, 0.1);
        padding: 5px 11px;
        border-radius: 8px;
        transition: .2s;
    }
    .tut-link:hover {
        background: var(--color-primary);
        color: #fff;
    }

    @media (max-width: 640px) {
        .tut-page-title { font-size: 21px !important; }
        .tut-card { padding: 12px; border-radius: 14px; }
        .tut-steps { gap: 8px; }
        .tut-step { padding: 12px; gap: 11px; border-radius: 12px; }
        .tut-num { width: 28px; height: 28px; font-size: 12px; border-radius: 8px; }
        .tut-head h3 { font-size: 13.5px; }
        .tut-tag { font-size: 10px; padding: 2px 7px; }
        .tut-body p { font-size: 12px; line-height: 1.5; }
        .tut-link { font-size: 11.5px; padding: 4px 10px; margin-top: 8px; }
    }
</style>

@endsection
