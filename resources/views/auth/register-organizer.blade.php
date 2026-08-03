<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @php
        $siteLogoPath = \App\Models\WebSetting::get('site_logo');
        $siteFaviconPath = \App\Models\WebSetting::get('site_favicon');
        $logoUrl = $siteLogoPath ? asset('storage/' . $siteLogoPath) : asset('images/logo.png');
        $faviconUrl = $siteFaviconPath ? asset('storage/' . $siteFaviconPath) : $logoUrl;
    @endphp
    <title>Daftar Penyelenggara — E-TestGo</title>
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --grad-start: #1db349;
            --grad-end: #a5cf36;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* Panel Kiri — Dekorasi Gradasi */
        .left-panel {
            background: linear-gradient(145deg, var(--grad-start) 0%, var(--grad-end) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -80px;
            width: 350px; height: 350px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .panel-brand { position: relative; z-index: 2; }
        .panel-brand img { height: 48px; }

        .panel-headline {
            position: relative;
            z-index: 2;
        }
        .panel-headline h2 {
            color: #fff;
            font-size: 36px;
            font-weight: 300;
            line-height: 1.3;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }
        .panel-headline h2 span { font-weight: 700; }
        .panel-headline p {
            color: rgba(255,255,255,0.8);
            font-size: 15px;
            font-weight: 300;
            line-height: 1.6;
        }

        .panel-stats {
            display: flex;
            gap: 32px;
            position: relative;
            z-index: 2;
        }
        .stat { color: #fff; }
        .stat-n { font-size: 28px; font-weight: 700; }
        .stat-l { font-size: 11px; font-weight: 400; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }

        /* Panel Kanan — Form Login */
        .right-panel {
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 64px;
        }
        .login-header { margin-bottom: 40px; }
        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }
        .login-header p { font-size: 14px; color: var(--text-muted); font-weight: 400; }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-input {
            width: 100%;
            padding: 14px 18px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            color: var(--text-dark);
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 400;
            transition: 0.3s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--grad-start);
            box-shadow: 0 0 0 3px rgba(29, 179, 73, 0.1);
        }
        .form-input::placeholder { color: #cbd5e1; }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
            letter-spacing: 0.3px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(29, 179, 73, 0.25);
            filter: brightness(1.05);
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 32px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: var(--grad-start); }

        .watermark { margin-top: 48px; font-size: 11px; font-weight: 400; color: #cbd5e1; }
        .watermark a { color: var(--grad-start); text-decoration: none; }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { padding: 48px 24px 32px; min-height: 280px; }
            .panel-brand img { height: 40px; }
            .panel-headline h2 { font-size: 22px; margin-bottom: 12px; }
            .panel-headline p { font-size: 13px; }
            .stat-n { font-size: 20px; }
            .right-panel { padding: 32px 24px; }
        }

        @media (display-mode: standalone) {
            .back-link { display: none !important; }
        }
    </style>
</head>
<body>
    <!-- Panel Kiri -->
    <div class="left-panel">
        <div class="panel-brand">
            <img src="{{ $logoUrl }}" alt="Logo E-TestGo">
        </div>
        <div class="panel-headline">
            <h2>Buat Akun,<br>Kelola Event,<br>& <span>Lebih Praktis</span></h2>
            <p>Mulai perjalanan Anda mengelola ujian digital yang terstruktur dan terpercaya bersama E-TestGo.</p>
        </div>
        <div class="panel-stats">
            <div class="stat">
                <div class="stat-n">100%</div>
                <div class="stat-l">Gratis</div>
            </div>
            <div class="stat">
                <div class="stat-n">Real-time</div>
                <div class="stat-l">Laporan</div>
            </div>
            <div class="stat">
                <div class="stat-n">Mudah</div>
                <div class="stat-l">Digunakan</div>
            </div>
        </div>
    </div>

    <!-- Panel Kanan -->
    <div class="right-panel" style="padding-top: 40px; padding-bottom: 40px;">
        <div class="login-header">
            <h1>Daftar Penyelenggara</h1>
            <p>Mulai kelola event ujian digital dengan platform E-TestGo.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <ul style="margin:0; padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('organizer.register.post') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama PIC / Pengelola</label>
                <input type="text" name="name" class="form-input" placeholder="Nama Anda" required value="{{ old('name') }}" autofocus>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Instansi / Sekolah</label>
                    <input type="text" name="institution_name" class="form-input" placeholder="Contoh: SMA 1 Merdeka" required value="{{ old('institution_name') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="text" name="phone" class="form-input" placeholder="0812xxxxxx" required value="{{ old('phone') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email Aktif</label>
                    <input type="email" name="email" class="form-input" placeholder="contoh@sekolah.com" required value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Profil PIC</label>
                    <input type="file" name="avatar" class="form-input" accept="image/*" required style="padding: 11px 18px;">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="password-input" class="form-input" placeholder="Minimal 8 karakter" required style="padding-right:48px;">
                        <button type="button" onclick="togglePassword('password-input', 'eye-icon', 'eye-off-icon')" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:4px;display:flex;align-items:center;" title="Tampilkan/Sembunyikan Password">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eye-off-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirmation" id="password-confirm-input" class="form-input" placeholder="Ketik ulang password" required style="padding-right:48px;">
                        <button type="button" onclick="togglePassword('password-confirm-input', 'eye-icon-confirm', 'eye-off-icon-confirm')" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:4px;display:flex;align-items:center;" title="Tampilkan/Sembunyikan Password">
                            <svg id="eye-icon-confirm" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eye-off-icon-confirm" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">
                Daftar Sekarang &nbsp;<i class="fas fa-user-plus"></i>
            </button>
        </form>

        <div style="text-align:center; margin-top:20px; padding-top:20px; border-top: 1px solid #E2E8F0;">
            <p style="font-size:13px; color:#64748b;">Sudah punya akun? 
                <a href="{{ route('admin.login') }}" style="color:var(--grad-start); font-weight:700; text-decoration:none;">Login di sini &rarr;</a>
            </p>
        </div>

        <a href="/apps" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="watermark">
            Developed by <a href="https://hvmdigital.id/jasa-pembuatan-website-surabaya-murah" target="_blank" rel="noopener">hvmdigital.id</a>
        </div>
    </div>
</body>
<script>
    function togglePassword(inputId, eyeIconId, eyeOffIconId) {
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeIconId);
        const eyeOffIcon = document.getElementById(eyeOffIconId);
        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.style.display = 'none';
            eyeOffIcon.style.display = 'block';
        } else {
            input.type = 'password';
            eyeIcon.style.display = 'block';
            eyeOffIcon.style.display = 'none';
        }
    }
</script>
</html>