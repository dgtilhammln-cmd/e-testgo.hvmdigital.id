@extends('layouts.app')

@section('title', 'Langganan & Tagihan - Organizer')
@section('page-title', 'Langganan & Tagihan')

@section('content')
    <style>
        .pricing-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .pricing-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--color-text-primary);
            margin-bottom: 12px;
        }

        .pricing-header p {
            font-size: 15px;
            color: var(--color-text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            align-items: stretch;
            max-width: 1080px;
            margin: 0 auto;
        }

        @media (max-width: 1100px) {
            .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
        }

        @media (max-width: 640px) {
            .pricing-grid {
                grid-template-columns: 1fr;
            }
        }

        .pricing-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            position: relative;
            transition: 0.3s;
        }

        .pricing-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }

        .pricing-card.popular {
            border: 2px solid var(--color-primary);
            box-shadow: 0 10px 24px rgba(29, 179, 73, 0.12);
            transform: scale(1.02);
        }

        .pricing-card.popular:hover {
            transform: scale(1.02) translateY(-4px);
        }

        .popular-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--color-primary), #a5cf36);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 100px;
            letter-spacing: 1px;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(29, 179, 73, .25);
        }

        .plan-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--color-text-primary);
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .plan-price {
            font-size: 28px;
            font-weight: 900;
            color: var(--color-text-primary);
            margin-bottom: 8px;
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            line-height: 1.1;
        }

        .plan-price span {
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-tertiary);
            margin-left: 4px;
        }

        .plan-desc {
            font-size: 12px;
            color: var(--color-text-secondary);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .features-list {
            list-style: none;
            margin: 0 0 24px 0;
            padding: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .features-list li {
            font-size: 12px;
            color: var(--color-text-primary);
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.4;
            font-weight: 600;
        }

        .features-list li i.fa-check-circle {
            color: var(--color-primary);
            font-size: 14px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .features-list li i.fa-times-circle {
            color: #cbd5e1;
            font-size: 14px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .features-list li.disabled {
            color: #94a3b8;
        }

        .btn-plan {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.25s;
            white-space: nowrap;
        }

        .btn-primary-plan {
            background: linear-gradient(135deg, var(--color-primary), #a5cf36);
            color: #fff;
            box-shadow: 0 4px 12px rgba(29, 179, 73, 0.2);
            border: none;
        }

        .btn-primary-plan:hover {
            box-shadow: 0 6px 16px rgba(29, 179, 73, 0.3);
            transform: translateY(-2px);
        }

        .btn-outline-plan {
            background: #fff;
            color: var(--color-text-primary);
            border: 2px solid transparent;
            background-image: linear-gradient(#fff, #fff), linear-gradient(135deg, var(--color-primary), #a5cf36);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .btn-outline-plan:hover {
            background-image: linear-gradient(#f0fdf4, #f0fdf4), linear-gradient(135deg, var(--color-primary), #a5cf36);
            color: var(--color-primary);
        }

        .btn-current {
            background: #f8fafc;
            color: #94a3b8;
            border: 2px dashed #cbd5e1;
            cursor: not-allowed;
            box-shadow: none;
            background-image: none;
        }

        .current-plan-banner {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 24px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .current-plan-info h4 {
            margin: 0 0 4px 0;
            font-size: 15px;
            color: var(--color-text-primary);
        }

        .current-plan-info p {
            margin: 0;
            font-size: 13px;
            color: var(--color-text-secondary);
        }
    </style>

    <div class="current-plan-banner">
        <div class="current-plan-info">
            <h4>Paket Anda Saat Ini: <span
                    style="color:var(--color-primary); text-transform:uppercase;">{{ $user->subscription_plan }}</span></h4>
            <p>Tingkatkan paket Anda untuk mendapatkan lebih banyak kapasitas dan fitur anti-kecurangan.</p>
        </div>
    </div>

    <div class="pricing-header">
        <h2>Pilih Paket Sesuai Kebutuhan Anda</h2>
        <p>Harga transparan, tanpa biaya tersembunyi. Skalakan ujian Anda bersama E-TestGo.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger"
            style="margin-bottom: 24px; background: #fef2f2; color: #dc2626; padding: 16px; border-radius: 8px; border: 1px solid #fecaca;">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> {{ session('error') }}
        </div>
    @endif

    <div class="pricing-grid">
        {{-- FREE --}}
        <div class="pricing-card">
            <div class="plan-name">Free</div>
            <div class="plan-price">Rp 0<span>/ selamanya</span></div>
            <div class="plan-desc">Cocok untuk mencoba sistem atau event skala sangat kecil.</div>

            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Maksimal 2 Event</li>
                <li><i class="fas fa-check-circle"></i> Maksimal 10 Peserta</li>
                <li><i class="fas fa-check-circle"></i> Sistem Penilaian Otomatis</li>
                <li class="disabled"><i class="fas fa-times-circle"></i> Fitur Anti-Kecurangan</li>
                <li class="disabled"><i class="fas fa-times-circle"></i> White-label Domain</li>
            </ul>

            @if($user->subscription_plan === 'free')
                <button class="btn-plan btn-current">Paket Saat Ini</button>
            @else
                <button class="btn-plan btn-current" disabled>Tidak Tersedia</button>
            @endif
        </div>

        {{-- STARTER --}}
        <div class="pricing-card">
            <div class="plan-name">Starter</div>
            <div class="plan-price">Rp 99K<span>/ bulan</span></div>
            <div class="plan-desc">Ideal untuk sekolah atau lembaga bimbingan belajar menengah.</div>

            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Maksimal 5 Event</li>
                <li><i class="fas fa-check-circle"></i> Maksimal 50 Peserta</li>
                <li><i class="fas fa-check-circle"></i> Sistem Penilaian Otomatis</li>
                <li><i class="fas fa-check-circle"></i> Fitur Anti-Kecurangan</li>
                <li class="disabled"><i class="fas fa-times-circle"></i> White-label Domain</li>
            </ul>

            @if($user->subscription_plan === 'starter')
                <button class="btn-plan btn-current">Paket Saat Ini</button>
            @else
                <a href="https://wa.me/6285179982373?text=Halo%20Admin%2C%20saya%20ingin%20upgrade%20akun%20E-TestGo%20saya%20ke%20paket%20STARTER.%0A%0AEmail%3A%20{{ $user->email }}"
                    target="_blank" class="btn-plan btn-outline-plan">Upgrade ke Starter</a>
            @endif
        </div>

        {{-- PRO --}}
        <div class="pricing-card popular">
            <div class="popular-badge">Paling Populer</div>
            <div class="plan-name">Pro</div>
            <div class="plan-price">Rp 299K<span>/ bulan</span></div>
            <div class="plan-desc">Solusi lengkap untuk event berskala besar dengan kapasitas tinggi.</div>

            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Maksimal <strong style="color:var(--color-primary)">200</strong>
                    Event</li>
                <li><i class="fas fa-check-circle"></i> Maksimal <strong style="color:var(--color-primary)">200</strong>
                    Peserta per Event</li>
                <li><i class="fas fa-check-circle"></i> Sistem Penilaian Otomatis</li>
                <li><i class="fas fa-check-circle"></i> Fitur Anti-Kecurangan</li>
                <li class="disabled"><i class="fas fa-times-circle"></i> White-label Domain</li>
            </ul>

            @if($user->subscription_plan === 'pro')
                <button class="btn-plan btn-current">Paket Saat Ini</button>
            @else
                <a href="https://wa.me/6285179982373?text=Halo%20Admin%2C%20saya%20ingin%20upgrade%20akun%20E-TestGo%20saya%20ke%20paket%20PRO.%0A%0AEmail%3A%20{{ $user->email }}"
                    target="_blank" class="btn-plan btn-primary-plan">Upgrade ke Pro</a>
            @endif
        </div>

        {{-- CUSTOM --}}
        <div class="pricing-card">
            <div class="plan-name">Custom</div>
            <div class="plan-price">Kontak<span> Kami</span></div>
            <div class="plan-desc">Untuk instansi dengan kebutuhan khusus, branding mandiri, dan kapasitas tak terbatas.
            </div>

            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> <strong style="color:var(--color-primary)">Unlimited</strong> Event
                </li>
                <li><i class="fas fa-check-circle"></i> <strong style="color:var(--color-primary)">Unlimited</strong>
                    Peserta</li>
                <li><i class="fas fa-paint-brush" style="color:var(--color-primary)"></i> White-Label &amp; Branding Khusus
                </li>
                <li><i class="fas fa-server" style="color:var(--color-primary)"></i> Setup Server &amp; Domain Mandiri</li>
                <li><i class="fas fa-headset" style="color:var(--color-primary)"></i> Dukungan Teknis Prioritas</li>
            </ul>

            <a href="https://wa.me/6285179982373?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20paket%20CUSTOM%20E-TestGo.%20Bisa%20berdiskusi%20lebih%20lanjut%3F"
                target="_blank" class="btn-plan btn-outline-plan">Hubungi Kami</a>
        </div>
    </div>

@endsection
