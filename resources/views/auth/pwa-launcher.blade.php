<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteLogoPath = \App\Models\WebSetting::get('site_logo');
        $siteFaviconPath = \App\Models\WebSetting::get('site_favicon');
        $logoUrl = $siteLogoPath ? asset('storage/' . $siteLogoPath) : asset('images/logo.png');
        $faviconUrl = $siteFaviconPath ? asset('storage/' . $siteFaviconPath) : $logoUrl;
    @endphp
    <title>Aplikasi E-TestGo</title>
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1db349">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --grad-start: #1db349;
            --grad-end: #a5cf36;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --surface: #ffffff;
            --border: #e2e8f0;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* SPLASH SCREEN */
        #splash {
            position: fixed; inset: 0; z-index: 10000;
            background: linear-gradient(145deg, var(--grad-start) 0%, var(--grad-end) 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity .6s ease, transform .6s ease;
        }
        #splash.hide { opacity: 0; transform: scale(1.05); pointer-events: none; }
        .splash-logo {
            width: 100px; height: 100px; border-radius: 28px;
            background: #fff; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex; align-items: center; justify-content: center;
            animation: splashPulse 1.5s ease-in-out infinite;
            padding: 15px;
        }
        .splash-logo img { width: 100%; height: 100%; object-fit: contain; }
        .splash-title { color: #fff; font-size: 28px; font-weight: 900; margin-top: 20px; letter-spacing: -0.5px; }
        .splash-sub { color: rgba(255,255,255,.9); font-size: 13px; font-weight: 600; margin-top: 8px; }
        .splash-loader { width: 48px; height: 4px; background: rgba(255,255,255,.2); border-radius: 4px; margin-top: 40px; overflow: hidden; }
        .splash-loader-bar { width: 0; height: 100%; background: #fff; border-radius: 4px; animation: splashLoad 2s ease forwards; }
        @keyframes splashPulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes splashLoad { 0% { width: 0; } 100% { width: 100%; } }

        /* MAIN PAGE */
        .launcher-page {
            min-height: 100vh; min-height: 100dvh;
            display: flex; flex-direction: column;
            opacity: 0; transition: opacity .5s ease .3s;
        }
        .launcher-page.show { opacity: 1; }

        /* Hero Header */
        .hero-header {
            background: linear-gradient(145deg, var(--grad-start) 0%, var(--grad-end) 100%);
            padding: 40px 24px 60px;
            position: relative; overflow: hidden;
        }
        .hero-header::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px; background: rgba(255,255,255,.08);
            border-radius: 50%;
        }
        .hero-logo-box {
            display: inline-flex; align-items: center; gap: 10px;
            background: #fff; padding: 8px 16px; border-radius: 12px;
            margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .hero-logo-box img { height: 24px; object-fit: contain; }
        .hero-title {
            color: #fff; font-size: 28px; font-weight: 800; line-height: 1.2;
            margin-bottom: 16px; text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .hero-desc {
            color: rgba(255,255,255,.9); font-size: 14px; font-weight: 500;
            line-height: 1.6; margin-bottom: 24px; max-width: 90%;
        }
        
        .hero-features {
            display: flex; gap: 20px; align-items: flex-start;
        }
        .feature-item h4 { color: #fff; font-size: 20px; font-weight: 900; margin-bottom: 4px; }
        .feature-item p { color: rgba(255,255,255,.8); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Content Area */
        .content-area {
            flex: 1; background: #fff; border-radius: 30px 30px 0 0;
            padding: 32px 24px; margin-top: -30px; position: relative; z-index: 2;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 20px; font-weight: 800; color: var(--text-dark);
            margin-bottom: 8px; text-align: center;
        }
        .section-sub {
            font-size: 13px; color: var(--text-muted); font-weight: 500;
            margin-bottom: 24px; text-align: center;
        }

        .btn-menu {
            display: flex; align-items: center; justify-content: space-between;
            background: #f8fafc; border: 2px solid var(--border);
            padding: 16px 20px; border-radius: 16px; text-decoration: none;
            margin-bottom: 12px; transition: .2s;
        }
        .btn-menu:active { transform: scale(0.98); }
        .btn-menu-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .btn-menu-text { flex: 1; margin: 0 16px; }
        .btn-menu-title { font-size: 15px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; }
        .btn-menu-sub { font-size: 12px; font-weight: 500; color: var(--text-muted); }
        .btn-menu-arrow { color: #cbd5e1; font-size: 16px; }
        
        .btn-primary {
            border-color: #dcfce7; background: #f0fdf4;
        }
        .btn-primary .btn-menu-icon { background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); color: #fff; }
        .btn-primary .btn-menu-title { color: #166534; }
        .btn-primary .btn-menu-arrow { color: var(--grad-start); }

        .btn-secondary {
            border-color: #e0e7ff; background: #eef2ff;
        }
        .btn-secondary .btn-menu-icon { background: linear-gradient(135deg, #4f46e5, #818cf8); color: #fff; }
        .btn-secondary .btn-menu-title { color: #3730a3; }
        .btn-secondary .btn-menu-arrow { color: #6366f1; }
        
        .btn-outline {
            border-color: var(--border); background: transparent;
        }
        .btn-outline .btn-menu-icon { background: #f1f5f9; color: var(--text-muted); }

        .footer-note {
            text-align: center; font-size: 12px; color: var(--text-muted);
            margin-top: 32px; font-weight: 500;
        }
        
        @media (min-width: 768px) {
            .launcher-page { align-items: center; justify-content: center; background: #f1f5f9; }
            .hero-header { width: 100%; max-width: 480px; border-radius: 24px 24px 0 0; padding: 40px; margin-top: 40px; }
            .content-area { width: 100%; max-width: 480px; border-radius: 0 0 24px 24px; padding: 40px; margin-top: 0; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        }
    </style>
</head>
<body>

{{-- SPLASH SCREEN --}}
<div id="splash">
    <div class="splash-logo">
        <img src="{{ $logoUrl }}" alt="Logo">
    </div>
    <div class="splash-title">E-TestGo</div>
    <div class="splash-sub">Computer Based Test Platform</div>
    <div class="splash-loader"><div class="splash-loader-bar"></div></div>
</div>

{{-- MAIN LAUNCHER --}}
<div class="launcher-page" id="launcherPage">
    
    <div class="hero-header">
        <div class="hero-logo-box">
            <img src="{{ $logoUrl }}" alt="Logo">
        </div>
        <h1 class="hero-title">Kelola Event, Soal & Peserta,<br>& Lebih Mudah</h1>
        <p class="hero-desc">Platform Computer Based Test (CBT) terpercaya untuk mengelola ujian digital secara terpusat.</p>
        
        <div class="hero-features">
            <div class="feature-item">
                <h4>100%</h4>
                <p>Digital</p>
            </div>
            <div class="feature-item">
                <h4>Real-time</h4>
                <p>Penilaian</p>
            </div>
            <div class="feature-item">
                <h4>Aman</h4>
                <p>Terenkripsi</p>
            </div>
        </div>
    </div>

    <div class="content-area">
        <h2 class="section-title">Selamat Datang</h2>
        <p class="section-sub">Silakan pilih layanan yang ingin Anda akses.</p>

        <a href="{{ route('login') }}" class="btn-menu btn-primary">
            <div class="btn-menu-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="btn-menu-text">
                <div class="btn-menu-title">Login Peserta</div>
                <div class="btn-menu-sub">Masuk untuk mengikuti ujian</div>
            </div>
            <div class="btn-menu-arrow"><i class="fas fa-chevron-right"></i></div>
        </a>

        <a href="{{ route('admin.login') }}" class="btn-menu btn-secondary">
            <div class="btn-menu-icon"><i class="fas fa-user-tie"></i></div>
            <div class="btn-menu-text">
                <div class="btn-menu-title">Login Penyelenggara</div>
                <div class="btn-menu-sub">Kelola event & ujian Anda</div>
            </div>
            <div class="btn-menu-arrow"><i class="fas fa-chevron-right"></i></div>
        </a>

        <a href="{{ route('organizer.register') }}" class="btn-menu btn-outline">
            <div class="btn-menu-icon"><i class="fas fa-building"></i></div>
            <div class="btn-menu-text">
                <div class="btn-menu-title">Daftar Penyelenggara</div>
                <div class="btn-menu-sub">Buat akun penyelenggara baru</div>
            </div>
            <div class="btn-menu-arrow"><i class="fas fa-chevron-right"></i></div>
        </a>
        
        <div class="footer-note">
            &copy; {{ date('Y') }} E-TestGo by HVM Digital
        </div>
    </div>

</div>

<script>
// Splash screen logic
setTimeout(() => {
    document.getElementById('splash').classList.add('hide');
    document.getElementById('launcherPage').classList.add('show');
    setTimeout(() => document.getElementById('splash').remove(), 700);
}, 2200);

// Service Worker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js');
}
</script>

</body>
</html>
