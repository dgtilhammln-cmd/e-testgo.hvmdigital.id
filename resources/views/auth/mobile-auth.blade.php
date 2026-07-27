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
    <title>E-TestGo — Platform CBT Terpercaya</title>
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

        /* ══════════ SPLASH SCREEN ══════════ */
        #splash {
            position: fixed; inset: 0; z-index: 10000;
            background: linear-gradient(145deg, var(--grad-start) 0%, var(--grad-end) 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity .6s ease, transform .6s ease;
        }
        #splash.hide { opacity: 0; transform: scale(1.05); pointer-events: none; }
        .splash-logo {
            width: 100px; height: 100px; border-radius: 28px;
            background: rgba(255,255,255,.15); backdrop-filter: blur(12px);
            display: flex; align-items: center; justify-content: center;
            animation: splashPulse 1.5s ease-in-out infinite;
            border: 3px solid rgba(255,255,255,.25);
        }
        .splash-logo img { width: 64px; height: 64px; object-fit: contain; filter: brightness(0) invert(1); }
        .splash-title { color: #fff; font-size: 28px; font-weight: 900; margin-top: 20px; letter-spacing: -0.5px; }
        .splash-sub { color: rgba(255,255,255,.7); font-size: 13px; font-weight: 600; margin-top: 8px; }
        .splash-loader { width: 48px; height: 4px; background: rgba(255,255,255,.2); border-radius: 4px; margin-top: 40px; overflow: hidden; }
        .splash-loader-bar { width: 0; height: 100%; background: #fff; border-radius: 4px; animation: splashLoad 2s ease forwards; }
        @keyframes splashPulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes splashLoad { 0% { width: 0; } 100% { width: 100%; } }

        /* ══════════ MAIN PAGE ══════════ */
        .auth-page {
            min-height: 100vh; min-height: 100dvh;
            display: flex; flex-direction: column;
            opacity: 0; transition: opacity .5s ease .3s;
        }
        .auth-page.show { opacity: 1; }

        /* ── Hero Header ── */
        .auth-hero {
            background: linear-gradient(145deg, var(--grad-start) 0%, var(--grad-end) 100%);
            padding: 48px 24px 60px; text-align: center;
            position: relative; overflow: hidden;
        }
        .auth-hero::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px; background: rgba(255,255,255,.08);
            border-radius: 50%;
        }
        .auth-hero::after {
            content: ''; position: absolute; bottom: -40px; left: -40px;
            width: 150px; height: 150px; background: rgba(255,255,255,.06);
            border-radius: 50%;
        }
        .hero-logo {
            width: 72px; height: 72px; border-radius: 20px;
            background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 16px; border: 2px solid rgba(255,255,255,.2);
        }
        .hero-logo img { width: 48px; height: 48px; object-fit: contain; filter: brightness(0) invert(1); }
        .hero-title { color: #fff; font-size: 24px; font-weight: 900; margin-bottom: 6px; }
        .hero-sub { color: rgba(255,255,255,.75); font-size: 13px; font-weight: 500; line-height: 1.5; }

        /* ── Content Area ── */
        .auth-content {
            flex: 1; background: #f8fafc; padding: 0 16px 24px;
            margin-top: -32px; position: relative; z-index: 2;
        }

        /* ── Tab Switcher ── */
        .tab-container {
            background: var(--surface); border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,.06);
            overflow: hidden; max-width: 440px; margin: 0 auto;
        }
        .tab-header {
            display: flex; background: #f1f5f9; padding: 4px; margin: 12px; border-radius: 12px;
        }
        .tab-btn {
            flex: 1; padding: 12px; text-align: center; font-size: 13px;
            font-weight: 700; border: none; background: transparent;
            color: var(--text-muted); cursor: pointer; border-radius: 10px;
            transition: .3s ease; position: relative;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
            color: #fff; box-shadow: 0 4px 12px rgba(29,179,73,.25);
        }
        .tab-btn i { margin-right: 6px; }

        .tab-body { padding: 20px; }
        .tab-panel { display: none; animation: fadeIn .3s ease; }
        .tab-panel.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

        /* ── Form Styles ── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: .3px; }
        .form-input-wrap {
            display: flex; align-items: center; gap: 0;
            border: 2px solid var(--border); border-radius: 12px;
            background: #f8fafc; overflow: hidden; transition: border-color .2s;
        }
        .form-input-wrap:focus-within { border-color: var(--grad-start); background: #fff; }
        .form-input-icon { padding: 0 14px; color: #94a3b8; font-size: 16px; flex-shrink: 0; }
        .form-input-wrap:focus-within .form-input-icon { color: var(--grad-start); }
        .form-input {
            flex: 1; border: none; outline: none; padding: 14px 14px 14px 0;
            font-family: inherit; font-size: 14px; font-weight: 600;
            background: transparent; color: var(--text-dark);
        }
        .form-input::placeholder { color: #cbd5e1; font-weight: 500; }
        .toggle-pw {
            padding: 0 14px; color: #94a3b8; cursor: pointer; border: none; background: none;
            font-size: 16px; flex-shrink: 0; transition: .2s;
        }
        .toggle-pw:hover { color: var(--grad-start); }

        .form-hint { font-size: 11px; color: #94a3b8; margin-top: 6px; line-height: 1.4; }
        .form-error {
            background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
            padding: 10px 14px; border-radius: 10px; font-size: 12px; font-weight: 600;
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .form-error i { flex-shrink: 0; }

        .submit-btn {
            width: 100%; padding: 16px; border: none; border-radius: 12px;
            font-family: inherit; font-size: 15px; font-weight: 800; cursor: pointer;
            color: #fff; background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
            box-shadow: 0 6px 20px rgba(29,179,73,.3);
            transition: .2s; text-transform: uppercase; letter-spacing: .5px;
        }
        .submit-btn:active { transform: scale(.97); }
        .submit-btn i { margin-right: 8px; }

        .form-check {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 16px; font-size: 13px; color: var(--text-muted);
        }
        .form-check input[type="checkbox"] {
            width: 18px; height: 18px; accent-color: var(--grad-start);
            border-radius: 4px; flex-shrink: 0;
        }

        /* ── Footer ── */
        .auth-footer {
            text-align: center; padding: 16px 24px 24px;
            font-size: 11px; color: #94a3b8; line-height: 1.5;
        }
        .auth-footer a { color: var(--grad-start); text-decoration: none; font-weight: 700; }

        /* ── Features Grid ── */
        .features {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin: 20px auto 0; max-width: 440px;
        }
        .feature-card {
            background: var(--surface); border-radius: 14px; padding: 16px;
            text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,.04);
            border: 1px solid #f1f5f9;
        }
        .feature-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; margin-bottom: 8px;
        }
        .feature-title { font-size: 12px; font-weight: 800; color: var(--text-dark); }
        .feature-desc { font-size: 10px; color: var(--text-muted); margin-top: 4px; }

        /* ── Desktop override: center + limit width ── */
        @media (min-width: 768px) {
            .auth-page { align-items: center; justify-content: center; }
            .auth-hero { width: 100%; padding: 40px 24px 56px; }
            .auth-content { max-width: 500px; width: 100%; }
            .features { max-width: 500px; }
        }
    </style>
</head>
<body>

{{-- ══════════ SPLASH SCREEN ══════════ --}}
<div id="splash">
    <div class="splash-logo">
        <img src="{{ $logoUrl }}" alt="E-TestGo">
    </div>
    <div class="splash-title">E-TestGo</div>
    <div class="splash-sub">Computer Based Test Platform</div>
    <div class="splash-loader"><div class="splash-loader-bar"></div></div>
</div>

{{-- ══════════ AUTH PAGE ══════════ --}}
<div class="auth-page" id="authPage">

    {{-- Hero Header --}}
    <div class="auth-hero">
        <div class="hero-logo">
            <img src="{{ $logoUrl }}" alt="E-TestGo">
        </div>
        <h1 class="hero-title">E-TestGo</h1>
        <p class="hero-sub">Platform Computer Based Test terpercaya<br>dari HVM Digital</p>
    </div>

    {{-- Content --}}
    <div class="auth-content">
        <div class="tab-container">
            <div class="tab-header">
                <button class="tab-btn active" onclick="switchTab('login')" id="tab-login-btn">
                    <i class="fas fa-sign-in-alt"></i>Login Peserta
                </button>
                <button class="tab-btn" onclick="switchTab('register')" id="tab-register-btn">
                    <i class="fas fa-user-plus"></i>Daftar Organizer
                </button>
            </div>
            <div class="tab-body">

                {{-- LOGIN TAB --}}
                <div class="tab-panel active" id="tab-login">
                    @if($errors->any())
                    <div class="form-error">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <form method="POST" action="{{ url('/dashboard/login') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">ID Peserta</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-id-card"></i></span>
                                <input type="text" name="participant_id" class="form-input" placeholder="Masukkan ID Peserta" value="{{ old('participant_id') }}" required autocomplete="username">
                            </div>
                            <div class="form-hint">ID diberikan oleh penyelenggara event Anda.</div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kode Akses</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" name="access_code" id="loginPw" class="form-input" placeholder="Masukkan kode akses" required autocomplete="current-password">
                                <button type="button" class="toggle-pw" onclick="togglePw('loginPw', this)"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <label class="form-check">
                            <input type="checkbox" name="remember"> Ingat saya di perangkat ini
                        </label>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-arrow-right"></i>Masuk
                        </button>
                    </form>
                </div>

                {{-- REGISTER TAB --}}
                <div class="tab-panel" id="tab-register">
                    @if(session('register_success'))
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:12px 14px;border-radius:10px;font-size:12px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-check-circle"></i>{{ session('register_success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('organizer.register.post') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-input" placeholder="Nama penyelenggara" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-input" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. WhatsApp</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fab fa-whatsapp"></i></span>
                                <input type="text" name="phone" class="form-input" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Lembaga / Instansi</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-building"></i></span>
                                <input type="text" name="institution" class="form-input" placeholder="Nama lembaga Anda" value="{{ old('institution') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="regPw" class="form-input" placeholder="Minimal 8 karakter" required>
                                <button type="button" class="toggle-pw" onclick="togglePw('regPw', this)"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="form-input-wrap">
                                <span class="form-input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password_confirmation" id="regPwC" class="form-input" placeholder="Ulangi password" required>
                                <button type="button" class="toggle-pw" onclick="togglePw('regPwC', this)"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-user-plus"></i>Daftar Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Features --}}
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-bolt"></i></div>
                <div class="feature-title">Super Cepat</div>
                <div class="feature-desc">Ujian instan tanpa lag</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#eff6ff;color:#3b82f6;"><i class="fas fa-shield-alt"></i></div>
                <div class="feature-title">Anti Curang</div>
                <div class="feature-desc">Sistem monitoring ketat</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#fef3c7;color:#d97706;"><i class="fas fa-trophy"></i></div>
                <div class="feature-title">Leaderboard</div>
                <div class="feature-desc">Klasemen real-time</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#fce7f3;color:#ec4899;"><i class="fas fa-certificate"></i></div>
                <div class="feature-title">Sertifikat</div>
                <div class="feature-desc">Cetak otomatis</div>
            </div>
        </div>
    </div>

    <div class="auth-footer">
        &copy; {{ date('Y') }} <a href="/">E-TestGo</a> by HVM Digital.<br>
        <a href="{{ route('admin.login') }}">Login sebagai Admin / Organizer</a>
    </div>
</div>

<script>
// Splash screen
setTimeout(() => {
    document.getElementById('splash').classList.add('hide');
    document.getElementById('authPage').classList.add('show');
    setTimeout(() => document.getElementById('splash').remove(), 700);
}, 2200);

// Tab switching
function switchTab(tab) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('tab-' + tab + '-btn').classList.add('active');
}

// Toggle password visibility
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

// Auto-switch to register tab if there are register errors
@if($errors->has('name') || $errors->has('email') || $errors->has('password') || session('register_success'))
setTimeout(() => switchTab('register'), 100);
@endif

// Service Worker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js');
}
</script>

</body>
</html>
