@extends('layouts.app')
@section('title', 'Tutorial Penggunaan Platform')
@section('content')

<div class="header-container" style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-book-reader" style="color: var(--color-primary);"></i> Panduan E-TestGo
    </h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Langkah demi langkah menggunakan platform CBT untuk penyelenggara.</p>
</div>

<div class="card" style="padding: 0; overflow: hidden; border-radius: 20px;">
    
    {{-- Header Banner --}}
    <div style="background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); padding: 2.5rem 2rem; color: #fff; text-align: center; position: relative;">
        <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        
        <i class="fas fa-rocket" style="font-size: 3rem; margin-bottom: 1rem; text-shadow: 0 4px 12px rgba(0,0,0,0.2);"></i>
        <h2 style="font-size: 1.75rem; font-weight: 800; margin: 0 0 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Mulai Ujian Pertamamu!</h2>
        <p style="font-size: 1rem; color: rgba(255,255,255,0.9); margin: 0; max-width: 500px; margin: 0 auto; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">Ikuti 5 langkah mudah ini untuk mempersiapkan dan menyelenggarakan ujian dengan lancar.</p>
    </div>

    {{-- Tutorial Steps --}}
    <div style="padding: 2rem;">
        
        <div class="tutorial-steps">
            
            {{-- Step 1 --}}
            <div class="tutorial-step">
                <div class="step-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-id-card"></i>
                </div>
                <div class="step-content">
                    <h3>1. Lengkapi Profil Instansi</h3>
                    <p>Pastikan Anda telah melengkapi data instansi dan Penanggung Jawab (PIC) di menu Pengaturan. Data ini akan ditampilkan pada E-Sertifikat dan E-Raport peserta.</p>
                    <a href="{{ route('organizer.settings.index') }}" class="step-btn">Ke Pengaturan <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="tutorial-step">
                <div class="step-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div class="step-content">
                    <h3>2. Buat Event Ujian</h3>
                    <p>Pergi ke menu <b>Event & Babak</b>. Klik tombol <i>"Buat Event"</i>. Isi nama event (misal: Ujian Tengah Semester), deskripsi, dan sistem penilaian.</p>
                    <a href="{{ route('organizer.events.index') }}" class="step-btn">Buat Event <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="tutorial-step">
                <div class="step-icon" style="background: #dcfce7; color: #16a34a;">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="step-content">
                    <h3>3. Tambah Babak & Soal</h3>
                    <p>Setelah Event dibuat, klik event tersebut untuk masuk ke detail. Tambahkan Babak (misal: Penyisihan). Di dalam Babak, Anda bisa mengimpor soal (Excel/Word) atau membuatnya manual.</p>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="tutorial-step">
                <div class="step-icon" style="background: #fce7f3; color: #db2777;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="step-content">
                    <h3>4. Import Peserta</h3>
                    <p>Masih di detail Event, masuk ke tab <b>Peserta</b>. Gunakan template Excel yang disediakan untuk mengimpor data peserta ujian secara massal beserta passwordnya.</p>
                </div>
            </div>

            {{-- Step 5 --}}
            <div class="tutorial-step">
                <div class="step-icon" style="background: #f3e8ff; color: #9333ea;">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="step-content">
                    <h3>5. Mulai Ujian & Pantau</h3>
                    <p>Ubah status Babak menjadi <b>"Dimulai"</b> (Aktif) agar peserta bisa mengakses soal. Anda dapat memantau pengerjaan secara realtime di menu <b>Leaderboard</b> atau <b>Statistik</b>.</p>
                    <a href="{{ route('organizer.leaderboard') }}" class="step-btn">Lihat Leaderboard <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
    .tutorial-steps {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .tutorial-step {
        display: flex;
        gap: 1.5rem;
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
        transition: 0.3s;
    }
    .tutorial-step:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.05);
        border-color: #cbd5e1;
    }
    .step-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .step-content h3 {
        margin: 0 0 0.5rem;
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--color-text);
    }
    .step-content p {
        margin: 0 0 1rem;
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.6;
    }
    .step-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--color-primary);
        text-decoration: none;
        background: rgba(29, 179, 73, 0.1);
        padding: 6px 12px;
        border-radius: 8px;
        transition: 0.2s;
    }
    .step-btn:hover {
        background: var(--color-primary);
        color: #fff;
    }

    @media (max-width: 640px) {
        .tutorial-step {
            flex-direction: column;
            gap: 1rem;
        }
        .step-icon {
            width: 48px;
            height: 48px;
            font-size: 1.25rem;
        }
    }
</style>

@endsection
