<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Aplikasi e-testgo</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1db349">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Manrope', sans-serif;
            min-height: 100vh;
            background: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Background blobs */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
        }
        .blob-1 { width: 500px; height: 500px; background: #1db349; top: -200px; right: -150px; }
        .blob-2 { width: 400px; height: 400px; background: #a5cf36; bottom: -150px; left: -100px; }

        .card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.6);
            border-radius: 32px;
            padding: 48px 40px;
            max-width: 460px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            position: relative;
            z-index: 1;
            animation: fadeUp 0.6s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .app-icon {
            width: 96px;
            height: 96px;
            border-radius: 24px;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 10px 30px rgba(29,179,73,0.3);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 5px 14px;
            border-radius: 100px;
            margin-bottom: 16px;
        }

        h1 {
            font-size: 28px;
            font-weight: 900;
            color: #064e3b;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        /* Stats row */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 32px;
        }
        .stat-item {
            background: #f0fdf4;
            border: 1px solid #d1fae5;
            border-radius: 16px;
            padding: 14px 10px;
        }
        .stat-value {
            font-size: 18px;
            font-weight: 900;
            color: #1db349;
            display: block;
        }
        .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
            display: block;
        }

        /* Download button */
        .btn-download {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 18px 32px;
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(29,179,73,0.35);
            transition: all 0.3s;
            margin-bottom: 12px;
        }
        .btn-download:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(29,179,73,0.45);
        }
        .btn-download:active { transform: translateY(0); }

        .btn-download .icon-wrap {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .btn-download .btn-text { text-align: left; line-height: 1.2; }
        .btn-download .btn-text small { display: block; font-size: 11px; font-weight: 500; opacity: 0.85; }
        .btn-download .btn-text span { font-size: 15px; }

        /* Features list */
        .features {
            text-align: left;
            margin-top: 28px;
            border-top: 1px solid #e2e8f0;
            padding-top: 24px;
        }
        .features h3 {
            font-size: 12px;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
        }
        .feature-item i {
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .note {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 16px;
            line-height: 1.6;
        }
        .note i { margin-right: 4px; }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 20px;
            transition: color 0.2s;
        }
        .back-link:hover { color: #1db349; }

        /* Progress animation on download */
        .download-progress {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #1db349;
            margin-top: 8px;
        }
        .download-progress.show { display: flex; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="card">
        <img src="/images/512x512.png" alt="e-testgo" class="app-icon">

        <div class="badge">
            <i class="fas fa-mobile-alt"></i>
            Versi Android
        </div>

        <h1>e-testgo App</h1>
        <p class="subtitle">Aplikasi Computer Based Test modern untuk peserta ujian. Tampil seperti aplikasi native, ringan dan cepat.</p>

        <div class="stats">
            <div class="stat-item">
                <span class="stat-value">1.4 MB</span>
                <span class="stat-label">Ukuran APK</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">v1.0</span>
                <span class="stat-label">Versi</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">5.0+</span>
                <span class="stat-label">Android</span>
            </div>
        </div>

        <a href="/downloads/e-testgo.apk" class="btn-download" id="downloadBtn" onclick="onDownloadClick()">
            <div class="icon-wrap">
                <i class="fas fa-download"></i>
            </div>
            <div class="btn-text">
                <small>Unduh Sekarang • GRATIS</small>
                <span>Download APK</span>
            </div>
        </a>

        <div class="download-progress" id="downloadProgress">
            <i class="fas fa-circle-notch fa-spin"></i>
            Memulai unduhan...
        </div>

        <div class="features">
            <h3>Fitur Unggulan</h3>
            <div class="feature-item">
                <i class="fas fa-bolt"></i>
                Tampilan penuh tanpa browser bar (seperti app asli)
            </div>
            <div class="feature-item">
                <i class="fas fa-wifi"></i>
                Tetap bisa diakses saat koneksi lambat
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                Anti-cheat & deteksi pelanggaran otomatis
            </div>
            <div class="feature-item">
                <i class="fas fa-clock"></i>
                Timer ujian real-time & sinkronisasi jawaban
            </div>
        </div>

        <p class="note">
            <i class="fas fa-info-circle"></i>
            Sebelum install, aktifkan <strong>Izinkan sumber tidak dikenal</strong> di Pengaturan > Keamanan Android Anda.
        </p>

        <a href="/app" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Beranda
        </a>
    </div>

    <script>
        function onDownloadClick() {
            const progress = document.getElementById('downloadProgress');
            progress.classList.add('show');
            setTimeout(() => {
                progress.innerHTML = '<i class="fas fa-check-circle" style="color:#1db349"></i> Unduhan dimulai! Cek notifikasi HP Anda.';
            }, 1500);
        }
    </script>
</body>
</html>
