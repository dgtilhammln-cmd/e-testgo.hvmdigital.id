<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteFaviconPath = \App\Models\WebSetting::get('site_favicon');
        $siteLogoPath = \App\Models\WebSetting::get('site_logo');
        $faviconUrl = $siteFaviconPath ? asset('storage/' . $siteFaviconPath) : ($siteLogoPath ? asset('storage/' . $siteLogoPath) : asset('images/logo.png'));
    @endphp
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1db349">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="E-TestGo">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <title>@yield('title', 'E-TestGo')</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
    <style>
        /* NProgress Customization */
        #nprogress .bar {
            background: #1db349 !important;
            height: 4px !important;
        }
        #nprogress .peg {
            box-shadow: 0 0 10px #1db349, 0 0 5px #1db349 !important;
        }
        #nprogress .spinner-icon {
            border-top-color: #1db349 !important;
            border-left-color: #1db349 !important;
        }

        /* Driver.js for Guided Tour */
        div.driver-popover {
            position: fixed !important;
            z-index: 1000000000 !important;
            display: block !important;
            visibility: visible !important;
            min-width: 260px !important;
            max-width: 340px !important;
            border-radius: 16px !important;
            padding: 20px 22px !important;
            font-family: 'Montserrat', sans-serif !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2) !important;
            border: none !important;
            background: #ffffff !important;
            color: #0f172a !important;
        }
        div.driver-popover * {
            font-family: 'Montserrat', sans-serif !important;
        }
        div.driver-popover-title {
            font-size: 1.15rem !important;
            font-weight: 800 !important;
            color: #1db349 !important;
            margin-bottom: 12px !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }
        div.driver-popover-description {
            font-size: 0.9rem !important;
            color: #475569 !important;
            line-height: 1.6 !important;
            margin-bottom: 20px !important;
        }
        div.driver-popover-footer {
            margin-top: 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            flex-wrap: nowrap !important;
            gap: 12px !important;
        }
        div.driver-popover-progress-text {
            font-size: 0.8rem !important;
            color: #94a3b8 !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
        }
        .driver-popover-navigation-btns {
            display: flex !important;
            gap: 8px !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
        }
        .driver-popover-prev-btn {
            background: #f1f5f9 !important;
            color: #64748b !important;
            border: none !important;
            text-shadow: none !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            white-space: nowrap !important;
        }
        .driver-popover-next-btn,
        .driver-popover-done-btn {
            background: linear-gradient(135deg, #1db349, #a5cf36) !important;
            color: #ffffff !important;
            border: none !important;
            text-shadow: none !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            white-space: nowrap !important;
        }
        button.driver-popover-close-btn {
            top: 15px !important;
            right: 15px !important;
            color: #94a3b8 !important;
        }
        .swal2-container {
            z-index: 2000000000 !important;
        }
        @media (max-width: 768px) {
            div.driver-popover {
                left: 12px !important;
                right: 12px !important;
                width: auto !important;
                min-width: 0 !important;
                max-width: 380px !important;
                margin: 0 auto !important;
                padding: 16px 18px !important;
                border-radius: 16px !important;
                box-sizing: border-box !important;
            }
            div.driver-popover-title {
                font-size: 1rem !important;
                margin-bottom: 8px !important;
                padding-right: 24px !important;
            }
            div.driver-popover-description {
                font-size: 0.84rem !important;
                margin-bottom: 14px !important;
            }
        }

        :root {
            --font-primary: 'Montserrat', sans-serif;
            --grad-start: #1db349;
            --grad-end: #a5cf36;
            --color-surface: #ffffff;
            --color-surface-soft: #f8fafc;
            --color-text-primary: #0f172a;
            --color-text-secondary: #475569;
            --color-text-tertiary: #94a3b8;
            --color-accent: #1db349;
            --color-primary: #1db349;
            --color-accent-light: rgba(29,179,73,0.08);
            --color-success: #10b981;
            --color-danger: #ef4444;
            --color-warning: #f59e0b;
            --color-info: #0ea5e9;
            --color-border: #e2e8f0;
            --color-surface-hover: #f1f5f9;
            --color-surface-card: #ffffff;
            --radius-sm: 8px; --radius-md: 12px; --radius-lg: 16px; --radius-xl: 20px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.06);
            --transition: 250ms ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: var(--font-primary);
            font-weight: 400;
            font-size: 14px;
            line-height: 1.5;
            background: var(--color-surface-soft);
            color: var(--color-text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }
        a { color: var(--color-accent); text-decoration: none; transition: var(--transition); }
        a:hover { color: #16943d; }

        /* ═══ LAYOUT ═══ */
        .app-container { display: flex; min-height: 100vh; }

        .sidebar {
            width: 230px;
            background: var(--color-surface);
            border-right: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; height: 100vh; z-index: 50;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .sidebar-brand {
            padding: 16px 12px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            text-align: center;
        }
        .sidebar-brand img {
            max-width: 80%;
            max-height: 48px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .sidebar-brand-text h2 { font-size: 11px; font-weight: 700; color: var(--color-text-primary); letter-spacing: -0.3px; }
        .sidebar-brand-text small { display: block; font-size: 9px; color: var(--color-text-tertiary); font-weight: 500; }

        .sidebar-nav { flex: 1; padding: 12px 8px 12px 10px; overflow-y: auto; overflow-x: hidden; display: flex; flex-direction: column; gap: 2px; scrollbar-width: thin; scrollbar-color: rgba(0,0,0,0.08) transparent; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px 8px 12px; color: var(--color-text-secondary);
            font-size: 12px; font-weight: 600; border-radius: var(--radius-sm); transition: var(--transition);
            min-width: 0; overflow: hidden;
        }
        .nav-item:hover { background: var(--color-surface-soft); color: var(--color-text-primary); }
        .nav-item.active {
            background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
            color: #fff; font-weight: 600;
            box-shadow: 0 2px 8px rgba(29,179,73,0.2);
        }
        .nav-item i { width: 16px; text-align: center; font-size: 13px; }

        .sidebar-footer { padding: 12px 10px; border-top: 1px solid rgba(0,0,0,0.05); }
        .btn-logout {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 8px; background: rgba(239,68,68,0.06); color: var(--color-danger);
            border: none; border-radius: var(--radius-sm); font-family: var(--font-primary);
            font-weight: 700; font-size: 12px; cursor: pointer; transition: var(--transition);
        }
        .btn-logout:hover { background: var(--color-danger); color: #fff; }

        .main-content { flex: 1; margin-left: 230px; display: flex; flex-direction: column; min-height: 100vh; }

        .topbar {
            height: 56px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.04);
            padding: 0 28px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-size: 16px; font-weight: 700; letter-spacing: -0.3px; }
        .user-badge {
            display: flex; align-items: center; gap: 8px;
            background: var(--color-surface-soft); padding: 6px 14px;
            border-radius: 100px; font-size: 12px; font-weight: 600; color: var(--color-text-secondary);
            border: 1px solid rgba(0,0,0,0.04);
        }

        .content-area { flex: 1; padding: 28px; max-width: 1100px; margin: 0 auto; width: 100%; }

        /* ═══ COMPONENTS ═══ */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 9px 18px; border-radius: 100px; font-family: var(--font-primary);
            font-weight: 600; font-size: 13px; cursor: pointer; border: 1px solid transparent;
            transition: var(--transition); text-decoration: none;
        }
        .btn-primary { background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); color: #fff; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(29,179,73,0.25); filter: brightness(1.05); }
        .btn-secondary { background: var(--color-surface-soft); color: var(--color-text-primary); border: 1px solid rgba(0,0,0,0.08); }
        .btn-secondary:hover { border-color: var(--color-text-primary); }
        .btn-danger { background: var(--color-danger); color: #fff; }
        .btn-success { background: var(--color-success); color: #fff; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }

        .card {
            background: var(--color-surface);
            border: 1px solid rgba(0,0,0,0.04);
            border-radius: var(--radius-xl);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid rgba(0,0,0,0.04);
        }
        .card-title { font-size: 15px; font-weight: 700; letter-spacing: -0.3px; }

        .stat-card {
            background: var(--color-surface); border: 1px solid rgba(0,0,0,0.04);
            border-radius: var(--radius-xl); padding: 20px; box-shadow: var(--shadow-sm);
            position: relative; overflow: hidden;
        }
        .stat-card::after {
            content: ''; position: absolute; top: 0; right: 0; width: 48px; height: 48px;
            background: var(--color-accent-light); border-radius: 0 0 0 100%;
        }
        .stat-value { font-size: 28px; font-weight: 700; display: block; line-height: 1; }
        .stat-label { font-size: 11px; color: var(--color-text-tertiary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 6px; display: block; }

        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--color-text-primary); margin-bottom: 6px; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 10px 14px; background: var(--color-surface-soft);
            border: 1.5px solid rgba(0,0,0,0.06); border-radius: var(--radius-md);
            color: var(--color-text-primary); font-family: var(--font-primary);
            font-size: 13px; font-weight: 400; transition: var(--transition);
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(29,179,73,0.08);
        }
        .form-textarea { resize: vertical; min-height: 80px; }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; font-size: 13px; border-bottom: 1px solid rgba(0,0,0,0.04); }
        th { color: var(--color-text-tertiary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 11px; background: var(--color-surface-soft); }
        td { color: var(--color-text-secondary); font-weight: 500; }
        tr:hover td { background: var(--color-surface-soft); }

        .badge { display: inline-flex; padding: 3px 10px; border-radius: 100px; font-size: 11px; font-weight: 700; }
        .badge-success { background: #dcfce7; color: #16a34a; }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .badge-info { background: #e0f2fe; color: #0284c7; }
        .badge-default { background: #f1f5f9; color: #475569; }

        .alert { padding: 14px 18px; border-radius: var(--radius-lg); font-size: 13px; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
        .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #d97706; }

        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        .empty-state { text-align: center; padding: 40px 20px; color: var(--color-text-tertiary); }
        .empty-state i { font-size: 40px; margin-bottom: 12px; display: block; color: var(--color-accent-light); }
        .empty-state p { font-size: 13px; font-weight: 500; color: var(--color-text-secondary); margin-bottom: 16px; }

        .watermark { text-align: center; padding: 16px; font-size: 11px; font-weight: 400; color: var(--color-text-tertiary); border-top: 1px solid rgba(0,0,0,0.04); margin-top: auto; }
        .watermark a { color: var(--color-accent); }

        .mt-2{margin-top:8px}.mt-4{margin-top:16px}.mt-6{margin-top:24px}
        .mb-4{margin-bottom:16px}.mb-6{margin-bottom:24px}
        .text-center{text-align:center}.text-right{text-align:right}
        .flex{display:flex}.items-center{align-items:center}.justify-between{justify-content:space-between}
        .gap-2{gap:8px}.gap-4{gap:16px}
        
        .dashboard-grid { display: grid; grid-template-columns: 1fr; gap: 16px; align-items: start; }
        @media (min-width: 769px) {
            .dashboard-grid.has-sidebar { grid-template-columns: 1fr 380px; }
        }

        .mobile-only { display: none; }

        /* Bottom Nav Mobile (Premium Luxury) */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 -4px 20px rgba(0,0,0,0.03);
            z-index: 100;
            padding-bottom: env(safe-area-inset-bottom);
        }
        .bottom-nav-inner {
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 65px;
        }
        .bnav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            height: 100%;
            text-decoration: none;
            color: var(--color-text-tertiary);
            transition: 0.3s;
            position: relative;
        }
        .bnav-item i { font-size: 20px; margin-bottom: 4px; transition: 0.3s; }
        .bnav-item span { font-size: 10px; font-weight: 600; }
        .bnav-item.active { color: var(--color-primary); }
        .bnav-item.active i { transform: translateY(-2px); }
        .bnav-item.active::after {
            content: ''; position: absolute; top: 0; left: 50%;
            transform: translateX(-50%); width: 30px; height: 3px;
            background: linear-gradient(90deg, var(--grad-start), var(--grad-end));
            border-radius: 0 0 4px 4px;
        }

        @media (max-width: 768px) {
            .grid-2,.grid-3,.grid-4{grid-template-columns:1fr; gap:12px;}
            .mobile-grid-2 { grid-template-columns: repeat(2, 1fr) !important; gap: 12px !important; }
            .sidebar{display:none;} /* Completely hide sidebar on mobile */
            .main-content{margin-left:0; padding-bottom: 80px; min-width: 0;} /* Extra padding for bottom nav */
            .bottom-nav { display: block; } /* Show bottom nav on mobile */
            
            /* Hide hamburger menu button on topbar if any */
            .topbar .menu-btn { display: none !important; }
            
            /* Notification Dropdown Mobile Fix */
            #notif-panel {
                position: fixed !important;
                top: 66px !important;
                left: 12px !important;
                right: 12px !important;
                width: auto !important;
                max-width: 420px;
                margin: 0 auto;
                border-radius: 18px !important;
            }
            #notif-list {
                max-height: 60vh !important;
            }
            
            /* Premium Mobile Adjustments */
            .content-area { padding: 8px 8px 90px 8px; min-width: 0; max-width: 100vw; overflow-x: hidden; }
            .card { padding: 12px; border-radius: var(--radius-lg); }
            .card-header { padding-bottom: 12px; margin-bottom: 12px; flex-direction: column; align-items: flex-start; gap: 8px; }
            .card-title { font-size: 16px; }
            .topbar { padding: 0 16px; height: 50px; }
            .topbar-title { font-size: 14px; }
            .stat-card { padding: 16px; border-radius: var(--radius-lg); }
            .stat-value { font-size: 24px; }
            
            /* Mobile Helpers for Inline Styles */
            .mobile-stack { flex-direction: column !important; align-items: flex-start !important; }
            .mobile-wrap { flex-wrap: wrap !important; }
            .mobile-p-4 { padding: 16px !important; }
            .mobile-p-3 { padding: 12px !important; }
            .mobile-text-sm { font-size: 12px !important; }
            .mobile-hide { display: none !important; }
            .desktop-only { display: none !important; }
            .mobile-only { display: block !important; }
            .mobile-center { text-align: center !important; justify-content: center !important; }
            .mobile-gap-2 { gap: 8px !important; }
            
            /* Mobile Buttons */
            .btn { padding: 8px 16px; font-size: 12px; }
            .table-wrapper { border-radius: var(--radius-sm); border: none; }
            th, td { padding: 10px 12px; font-size: 12px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand" style="justify-content:center; padding: 1rem;">
                @php $sidebarLogo = \App\Models\WebSetting::get('site_logo'); @endphp
                <img src="{{ $sidebarLogo ? asset('storage/' . $sidebarLogo) : asset('images/logo.png') }}" alt="Logo" style="height: 45px; width: auto;">
            </div>
            <nav class="sidebar-nav">
                @if(auth()->check() && auth()->user()->isSuperAdmin())
                    <a href="{{ route('superadmin.dashboard') }}" class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <div class="nav-group-title" style="font-size:11px;font-weight:800;color:var(--color-text-tertiary);text-transform:uppercase;letter-spacing:1px;margin:16px 20px 8px;">Organizer Management</div>
                    <a href="{{ route('superadmin.organizers.index') }}" class="nav-item {{ request()->routeIs('superadmin.organizers.*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog"></i> Semua Organizer
                    </a>
                    <a href="{{ route('superadmin.events.all') }}" class="nav-item {{ request()->routeIs('superadmin.events.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> Semua Event
                    </a>

                    <div class="nav-group-title" style="font-size:11px;font-weight:800;color:var(--color-text-tertiary);text-transform:uppercase;letter-spacing:1px;margin:16px 20px 8px;">Master Data</div>
                    <a href="{{ route('superadmin.master.participants') }}" class="nav-item {{ request()->routeIs('superadmin.master.participants') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i> Data Peserta
                    </a>
                    <a href="{{ route('superadmin.master.questions') }}" class="nav-item {{ request()->routeIs('superadmin.master.questions') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i> Data Soal
                    </a>
                    <div class="nav-group-title" style="font-size:11px;font-weight:800;color:var(--color-text-tertiary);text-transform:uppercase;letter-spacing:1px;margin:16px 20px 8px;">Kelola Website</div>
                    <a href="{{ route('superadmin.web-settings.hero') }}" class="nav-item {{ request()->routeIs('superadmin.web-settings.hero') ? 'active' : '' }}">
                        <i class="fas fa-paint-brush"></i> Teks Hero
                    </a>
                    <a href="{{ route('superadmin.web-settings.logos') }}" class="nav-item {{ request()->routeIs('superadmin.web-settings.logos') ? 'active' : '' }}">
                        <i class="fas fa-handshake"></i> Logo & Sponsor
                    </a>
                    <a href="{{ route('superadmin.web-settings.instagram') }}" class="nav-item {{ request()->routeIs('superadmin.web-settings.instagram') ? 'active' : '' }}">
                        <i class="fab fa-instagram"></i> Instagram Feeds
                    </a>
                    <a href="{{ route('superadmin.web-settings.footer') }}" class="nav-item {{ request()->routeIs('superadmin.web-settings.footer') ? 'active' : '' }}">
                        <i class="fas fa-shoe-prints"></i> Footer & Kontak
                    </a>
                    <a href="{{ route('superadmin.app-info') }}" class="nav-item {{ request()->routeIs('superadmin.app-info') ? 'active' : '' }}">
                        <i class="fas fa-code-branch"></i> Info Update & Versi
                    </a>
                    <a href="{{ route('superadmin.artikel.index') }}" class="nav-item {{ request()->routeIs('superadmin.artikel.*') ? 'active' : '' }}">
                        <i class="fas fa-newspaper"></i> Blog Artikel
                    </a>
                    <a href="{{ route('superadmin.exam-banners.index') }}" class="nav-item {{ request()->routeIs('superadmin.exam-banners.*') ? 'active' : '' }}">
                        <i class="fas fa-desktop"></i> Banner Slide Ujian
                    </a>
                    <div style="margin: 20px 0 8px 16px; font-size: 11px; font-weight: 800; color: var(--color-text-tertiary); text-transform: uppercase; letter-spacing: 1px;">Laporan</div>
                    <a href="{{ route('superadmin.tickets.index') }}" class="nav-item {{ request()->routeIs('superadmin.tickets.*') ? 'active' : '' }}">
                        <i class="fas fa-headset"></i> Kendala Peserta
                        @php $openTicketsAll = \App\Models\ParticipantTicket::where('status', 'open')->count(); @endphp
                        @if($openTicketsAll > 0)
                            <span style="margin-left:auto;font-size:10px;background:#ef4444;color:#fff;padding:2px 6px;border-radius:10px;font-weight:800;">{{ $openTicketsAll }}</span>
                        @endif
                    </a>
                @elseif(auth()->check() && auth()->user()->isOrganizer())
                    <a href="{{ route('organizer.dashboard') }}" id="tour-dashboard" class="nav-item {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="{{ route('organizer.events.index') }}" id="tour-events" class="nav-item {{ request()->routeIs('organizer.events.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i> Event & Babak
                    </a>
                    <a href="{{ route('organizer.statistik.index') }}" id="tour-statistics" class="nav-item {{ request()->routeIs('organizer.statistik.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Statistik
                    </a>
                    <a href="{{ route('organizer.certificates.index') }}" id="tour-certificates" class="nav-item {{ request()->routeIs('organizer.certificates.*') ? 'active' : '' }}">
                        <i class="fas fa-award"></i> E-Sertifikat / E-Raport
                    </a>
                    <a href="{{ route('organizer.leaderboard') }}" id="tour-leaderboard" class="nav-item {{ request()->routeIs('organizer.leaderboard') ? 'active' : '' }}">
                        <i class="fas fa-trophy"></i> Leaderboard
                    </a>
                    <div class="nav-group-title" style="font-size:11px;font-weight:800;color:var(--color-text-tertiary);text-transform:uppercase;letter-spacing:1px;margin:16px 20px 8px;">Pengaturan</div>
                    <a href="{{ route('organizer.settings.index') }}" id="tour-settings" class="nav-item {{ request()->routeIs('organizer.settings.index') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i> Pengaturan Akun
                    </a>
                    <a href="{{ route('organizer.tutorial') }}" id="tour-tutorial" class="nav-item {{ request()->routeIs('organizer.tutorial') ? 'active' : '' }}">
                        <i class="fas fa-book-reader"></i> Panduan Penggunaan
                    </a>
                    
                    <a href="{{ route('organizer.upgrade') }}" id="tour-billing" class="nav-item {{ request()->routeIs('organizer.upgrade') ? 'active' : '' }}" style="margin-top:20px;background:linear-gradient(135deg,var(--color-primary),#15803d);color:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:700;gap:8px;box-shadow:0 4px 12px rgba(22,163,74,.2);">
                        <i class="fas fa-crown" style="color:#fef08a;"></i> Langganan & Tagihan
                    </a>
                    <style>
                        .upgrade-nav-item { color: var(--color-primary); }
                        .upgrade-nav-item i { color: #d97706; }
                        .upgrade-nav-item:hover { color: #fff; background: var(--color-primary); }
                        .upgrade-nav-item:hover i { color: #fff; }
                        .upgrade-nav-item.active { color: #fff; background: var(--color-primary); }
                        .upgrade-nav-item.active i { color: #fff; }
                    </style>
                    
                    <div style="margin: 20px 0 8px 16px; font-size: 11px; font-weight: 800; color: var(--color-text-tertiary); text-transform: uppercase; letter-spacing: 1px;">Laporan</div>
                    <a href="{{ route('organizer.tickets.index') }}" class="nav-item {{ request()->routeIs('organizer.tickets.*') ? 'active' : '' }}">
                        <i class="fas fa-headset"></i> Kendala Peserta
                        @php $openTickets = \App\Models\ParticipantTicket::where('organizer_id', auth()->id())->where('status', 'open')->count(); @endphp
                        @if($openTickets > 0)
                            <span style="margin-left:auto;font-size:10px;background:#ef4444;color:#fff;padding:2px 6px;border-radius:10px;font-weight:800;">{{ $openTickets }}</span>
                        @endif
                    </a>
                @elseif(auth()->check() && auth()->user()->isParticipant())
                    <a href="{{ route('peserta.dashboard') }}" id="tour-peserta-dashboard" class="nav-item {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard Peserta
                    </a>
                    <a href="{{ route('peserta.events') }}" id="tour-peserta-events" class="nav-item {{ request()->routeIs('peserta.events') ? 'active' : '' }}">
                        <i class="fas fa-certificate"></i> Event & E-Raport
                    </a>
                    <a href="{{ route('peserta.leaderboard') }}" id="tour-peserta-leaderboard" class="nav-item {{ request()->routeIs('peserta.leaderboard*') ? 'active' : '' }}">
                        <i class="fas fa-trophy"></i> Leaderboard
                    </a>
                    <a href="{{ route('peserta.tickets.index') }}" class="nav-item {{ request()->routeIs('peserta.tickets.*') ? 'active' : '' }}">
                        <i class="fas fa-comments"></i> Pesan & Bantuan
                        @php
                            $unreadTickets = \App\Models\ParticipantTicket::where('user_id', auth()->id())
                                ->where('status', 'open')
                                ->where(function($q) {
                                    $q->whereNotNull('reply')
                                      ->orWhereHas('messages', fn($m) => $m->whereIn('sender_role', ['organizer', 'superadmin']));
                                })
                                ->count();
                        @endphp
                        @if($unreadTickets > 0)
                            <span style="background:var(--color-danger);color:#fff;font-size:10px;font-weight:700;padding:2px 6px;border-radius:10px;margin-left:auto;">{{ $unreadTickets }}</span>
                        @endif
                    </a>
                @endif
            </nav>
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-title">
                    <span class="desktop-only">@yield('page-title', 'Dashboard')</span>
                    <img class="mobile-only" src="{{ $sidebarLogo ? asset('storage/' . $sidebarLogo) : asset('images/logo.png') }}" alt="E-TestGo" style="height:26px;width:auto;max-width:140px;object-fit:contain;">
                </div>
                <div style="display:flex;align-items:center;gap:16px;">
                    @if(auth()->check() && auth()->user()->isOrganizer())
                        @php
                            $plan = strtoupper(auth()->user()->subscription_plan);
                            $expiresAt = auth()->user()->subscription_expires_at;
                            $isLifetime = is_null($expiresAt);
                            
                            $badgeColor = match($plan) {
                                'PRO' => 'background:linear-gradient(135deg, #fbbf24, #d97706); color:#fff;',
                                'CUSTOM' => 'background:linear-gradient(135deg, #1d4ed8, #1e3a8a); color:#fff;',
                                'STARTER' => 'background:linear-gradient(135deg, #60a5fa, #2563eb); color:#fff;',
                                default => 'background:linear-gradient(135deg, #9ca3af, #4b5563); color:#fff;'
                            };
                        @endphp
                        <a href="{{ route('organizer.upgrade') }}" class="mobile-hide" style="display:flex; flex-direction:column; align-items:flex-end; margin-right:8px; line-height:1.2; text-decoration:none; cursor:pointer;" title="Kelola Langganan & Tagihan">
                            <span style="font-size:11px;font-weight:800;padding:3px 8px;border-radius:6px; {{ $badgeColor }}">
                                Paket {{ $plan }}
                            </span>
                            <span style="font-size:10px;color:var(--color-text-tertiary);margin-top:4px;font-weight:600; transition:color 0.2s;" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text-tertiary)'">
                                {{ $isLifetime ? 'Aktif Selamanya' : 'Berlaku s/d ' . $expiresAt->format('d M Y') }}
                            </span>
                        </a>
                    @endif

                    {{-- Tour Trigger --}}
                    @if(auth()->user()->isOrganizer())
                        <div style="position:relative;" id="tour-dropdown-wrapper">
                            <button id="tourDropdownBtn" onclick="toggleTourMenu(event)" style="background:var(--color-surface-soft);border:1px solid var(--color-border);border-radius:14px;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;transition:.2s;color:var(--color-text-secondary);" title="Aktifkan Panduan Interaktif">
                                <i class="fas fa-route" style="font-size:16px;"></i>
                            </button>
                            <div id="tourDropdownMenu" style="display:none;position:absolute;top:50px;right:0;width:300px;background:#fff;border-radius:16px;box-shadow:0 16px 40px rgba(0,0,0,0.12);z-index:9999;overflow:hidden;border:1px solid var(--color-border);">
                                <div style="padding:12px 16px;border-bottom:1px solid var(--color-border);background:linear-gradient(135deg,#f0fdf4,#dcfce7);">
                                    <p style="font-size:12px;font-weight:800;color:#166534;margin:0;"><i class="fas fa-route" style="margin-right:6px;"></i>Aktifkan Panduan Interaktif</p>
                                </div>
                                <a href="javascript:void(0)" onclick="triggerTour('organizer')" style="display:flex;align-items:center;padding:14px 16px;text-decoration:none;color:var(--color-text-primary);font-size:13px;font-weight:700;border-bottom:1px solid var(--color-border);transition:.2s;" onmouseover="this.style.background='var(--color-surface-soft)'" onmouseout="this.style.background='#fff'">
                                    <div style="width:32px;height:32px;background:#dbeafe;color:#2563eb;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0;">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <div>
                                        <div>Panduan Penyelenggara</div>
                                        <div style="font-size:11px;font-weight:500;color:var(--color-text-tertiary);margin-top:2px;">Jalankan tour panduan untuk akun ini</div>
                                    </div>
                                </a>
                                <a href="javascript:void(0)" onclick="triggerTour('peserta')" style="display:flex;align-items:center;padding:14px 16px;text-decoration:none;color:var(--color-text-primary);font-size:13px;font-weight:700;transition:.2s;" onmouseover="this.style.background='var(--color-surface-soft)'" onmouseout="this.style.background='#fff'">
                                    <div style="width:32px;height:32px;background:#dcfce7;color:#16a34a;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0;">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <div>
                                        <div>Panduan Peserta</div>
                                        <div style="font-size:11px;font-weight:500;color:var(--color-text-tertiary);margin-top:2px;">Aktifkan tour untuk semua peserta</div>
                                    </div>
                                </a>
                            </div>
                        </div>


                        <script>
                            function toggleTourMenu(e) {
                                e.stopPropagation();
                                const menu = document.getElementById('tourDropdownMenu');
                                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
                            }

                            document.addEventListener('click', function(e) {
                                const wrapper = document.getElementById('tour-dropdown-wrapper');
                                if (wrapper && !wrapper.contains(e.target)) {
                                    const menu = document.getElementById('tourDropdownMenu');
                                    if (menu) menu.style.display = 'none';
                                }
                            });

                            function triggerTour(type) {
                                const menu = document.getElementById('tourDropdownMenu');
                                if (menu) menu.style.display = 'none';

                                if (type === 'organizer') {
                                    sessionStorage.setItem('force_organizer_tour', 'true');
                                    window.location.href = "{{ route('organizer.dashboard') }}";
                                } else {
                                    fetch("{{ route('organizer.tour.activate-peserta') }}", {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                        }
                                    }).then(r => r.json()).then(data => {
                                        const modal = document.getElementById('pesertaTourModal');
                                        if (modal) modal.style.display = 'flex';
                                    });
                                }
                            }
                        </script>
                    @else
                        @php
                            if(auth()->user()->isParticipant()) {
                                $msgUrl = route('peserta.tickets.index');
                            } else {
                                $msgUrl = route('superadmin.tickets.index');
                            }
                        @endphp
                        <a href="{{ $msgUrl }}" class="mobile-hide" style="background:var(--color-surface-soft);border:1px solid var(--color-border);border-radius:14px;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;transition:.2s;text-decoration:none;" title="Pesan & Tiket">
                            <i class="fas fa-comment-dots" style="font-size:15px;color:var(--color-text-secondary);"></i>
                            @if(isset($unreadTickets) && $unreadTickets > 0)
                                <span style="position:absolute;top:6px;right:6px;width:8px;height:8px;background:#ef4444;border-radius:50%;border:1.5px solid #fff;"></span>
                            @endif
                        </a>
                    @endif

                    {{-- Notification Bell --}}
                    <div style="position:relative;" id="notif-wrapper">
                        <button id="notif-bell" onclick="toggleNotifPanel()" style="background:var(--color-surface-soft);border:1px solid var(--color-border);border-radius:14px;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;transition:.2s;" title="Notifikasi">
                            <i class="fas fa-bell" style="font-size:15px;color:var(--color-text-secondary);"></i>
                            <span id="notif-badge" style="display:none;position:absolute;top:6px;right:6px;width:8px;height:8px;background:#ef4444;border-radius:50%;border:1.5px solid #fff;"></span>
                        </button>

                        {{-- Dropdown Panel --}}
                        <div id="notif-panel" style="display:none;position:absolute;top:calc(100% + 12px);right:0;width:360px;background:#fff;border-radius:18px;box-shadow:0 20px 48px rgba(15,23,42,.14),0 0 0 1px rgba(15,23,42,.06);z-index:9000;overflow:hidden;">
                            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--color-border);background:#fff;">
                                <h4 style="font-size:14px;font-weight:800;color:var(--color-text-primary);margin:0;display:flex;align-items:center;gap:8px;">
                                    <span style="width:26px;height:26px;border-radius:8px;background:rgba(29,179,73,0.1);color:var(--color-primary);display:inline-flex;align-items:center;justify-content:center;font-size:12px;">
                                        <i class="fas fa-bell"></i>
                                    </span>
                                    Notifikasi
                                </h4>
                                <button onclick="markAllRead()" style="font-size:11.5px;font-weight:700;color:var(--color-primary);background:rgba(29,179,73,0.08);border:none;cursor:pointer;padding:5px 10px;border-radius:8px;transition:.15s;" title="Tandai semua dibaca">Baca Semua</button>
                            </div>
                            <div id="notif-list" style="max-height:380px;overflow-y:auto;background:#fff;"></div>
                            <div style="padding:10px 18px;border-top:1px solid var(--color-border);text-align:center;background:var(--color-surface-soft);">
                                <span style="font-size:11px;color:var(--color-text-tertiary);font-weight:500;">Menampilkan 20 notifikasi terbaru</span>
                            </div>
                        </div>
                    </div>

                    <div style="position:relative;">
                        <div class="user-badge" style="cursor:pointer;{{ auth()->user()->getAvatarUrl() ? 'padding:4px 12px 4px 6px;' : '' }}" onclick="document.getElementById('user-dropdown').style.display = document.getElementById('user-dropdown').style.display === 'block' ? 'none' : 'block'">
                            @if(auth()->user()->getAvatarUrl())
                                <img src="{{ auth()->user()->getAvatarUrl() }}" alt="Profile" style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:1.5px solid #fff;box-shadow:0 2px 6px rgba(29,179,73,0.2);flex-shrink:0;">
                            @else
                                <i class="fas fa-user-circle" style="color:var(--color-accent);font-size:18px;"></i>
                            @endif
                            {{ explode(' ', trim(auth()->user()->name))[0] }}
                            <i class="fas fa-chevron-down" style="font-size:10px;margin-left:4px;color:var(--color-text-tertiary);"></i>
                        </div>
                        <div id="user-dropdown" style="display:none;position:absolute;right:0;top:40px;background:var(--color-surface);box-shadow:0 8px 24px rgba(0,0,0,.15);border-radius:12px;padding:8px;min-width:180px;z-index:50;border:1px solid var(--color-border);">
                            <a href="#" onclick="document.getElementById('user-dropdown').style.display='none'; document.getElementById('settings-modal').style.display='flex'; return false;" style="display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-text-primary);text-decoration:none;border-radius:8px;font-size:13px;font-weight:600;transition:.15s;" onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background=''">
                                <i class="fas fa-cog" style="color:var(--color-primary);width:16px;"></i> Pengaturan
                            </a>
                            @if(auth()->user()->isOrganizer())
                            <a href="{{ route('organizer.upgrade') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-text-primary);text-decoration:none;border-radius:8px;font-size:13px;font-weight:600;transition:.15s;" onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background=''">
                                <i class="fas fa-crown" style="color:#eab308;width:16px;"></i> Upgrade Premium
                            </a>
                            @endif
                            <div style="height:1px;background:var(--color-border);margin:6px 0;"></div>
                            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" style="width:100%;display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-danger);background:none;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:.15s;text-align:left;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background=''">
                                    <i class="fas fa-sign-out-alt" style="width:16px;"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}</div>
                @endif
                @yield('content')
                
                @include('components.incomplete-profile-popup')
            </div>
            <div class="watermark">Developed by <a href="https://hvmdigital.id/jasa-pembuatan-website-surabaya-murah" target="_blank" rel="noopener">hvmdigital.id</a></div>
        </main>
    </div>

    {{-- HUBUNGI KAMI WIDGET (Hanya untuk Peserta) --}}
    @if(auth()->check() && auth()->user()->isParticipant())
    <div id="contact-widget-container" style="position:fixed;bottom:80px;right:20px;z-index:9990;font-family:'Montserrat',sans-serif;">
        {{-- Floating Button --}}
        <button id="contact-fab" onclick="toggleContactForm()" style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;box-shadow:0 8px 24px rgba(29,179,73,.3);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .3s cubic-bezier(.4,0,.2,1);position:relative;z-index:10;">
            <i class="fas fa-headset" style="font-size:22px;transition:.3s;" id="contact-icon"></i>
            <span style="position:absolute;top:-3px;right:-3px;width:13px;height:13px;background:#ef4444;border-radius:50%;border:2px solid #fff;animation:pulse-lp 2s infinite;"></span>
        </button>

        {{-- Contact Form --}}
        <div id="contact-form-card" class="contact-card-custom" style="position:absolute;bottom:70px;right:0;width:320px;max-height:calc(100vh - 100px);overflow-y:auto;background:#fff;border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,.18);border:1px solid var(--color-border);transform-origin:bottom right;transform:scale(0.8);opacity:0;pointer-events:none;transition:all .3s cubic-bezier(.4,0,.2,1);">
            <div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));padding:14px 16px;color:#fff;position:relative;border-radius:20px 20px 0 0;">
                <div style="position:absolute;top:-20px;right:-20px;width:70px;height:70px;background:rgba(255,255,255,.05);border-radius:50%;"></div>
                <div style="display:flex;align-items:center;justify-content:space-between;position:relative;z-index:2;">
                    <div>
                        <h4 style="font-size:15px;font-weight:800;margin:0 0 3px;display:flex;align-items:center;gap:7px;">
                            <i class="fas fa-headset" style="color:var(--grad-start);"></i> Butuh Bantuan?
                        </h4>
                        <p style="font-size:11px;color:rgba(255,255,255,.6);margin:0;">Kirim pesan ke penyelenggara atau E-TestGo.</p>
                    </div>
                    <a href="{{ route('peserta.tickets.index') }}" title="Lihat Riwayat" style="color:rgba(255,255,255,.6);font-size:13px;text-decoration:none;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">
                        <i class="fas fa-history"></i>
                    </a>
                </div>
            </div>
            <div style="padding:14px 16px;">
                <form id="contact-form" action="{{ route('peserta.tickets.store') }}" method="POST">
                    @csrf

                    {{-- Recipient Selector --}}
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:7px;">Kirimkan ke</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                            <label style="cursor:pointer;">
                                <input type="radio" name="recipient_type" value="organizer" checked style="display:none;" class="fab-rt-radio">
                                <div class="fab-rt-card" id="fab-org-card" style="padding:10px 6px;border:2px solid var(--color-primary);border-radius:10px;background:linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02));text-align:center;transition:.2s;font-size:11px;">
                                    <i class="fas fa-user-tie" style="color:var(--color-primary);font-size:24px;display:block;margin-bottom:6px;"></i>
                                    <span style="font-weight:700;color:var(--color-text-primary);">Penyelenggara</span>
                                </div>
                            </label>
                            <label style="cursor:pointer;">
                                <input type="radio" name="recipient_type" value="superadmin" style="display:none;" class="fab-rt-radio">
                                <div class="fab-rt-card" id="fab-super-card" style="padding:10px 6px;border:2px solid var(--color-border);border-radius:10px;background:var(--color-surface-soft);text-align:center;transition:.2s;font-size:11px;">
                                    <img src="{{ \App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png') }}" style="height:24px;margin-bottom:6px;display:inline-block;filter:grayscale(100%);opacity:0.6;transition:all .2s;" class="fab-logo-img">
                                    <span style="font-weight:700;color:var(--color-text-primary);display:block;">E-TestGo</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    @php
                        $userEvents = auth()->check() && auth()->user()->isParticipant()
                            ? \App\Models\Participant::where('user_id', auth()->id())->with('event:id,name')->get()->pluck('event')->unique('id')->filter()
                            : collect();
                        $defaultEventId = $userEvents->first()?->id ?? 'general';
                    @endphp

                    <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                    <input type="hidden" name="wa_number" value="{{ auth()->user()->phone ?: '-' }}">
                    <input type="hidden" name="event_id" value="{{ $defaultEventId }}">
                    <input type="hidden" name="needs" value="Pertanyaan Umum">

                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:4px;">Pesan / Kendala</label>
                        <textarea name="message" required rows="3" style="width:100%;padding:10px 12px;border:1px solid var(--color-border);border-radius:10px;font-size:12.5px;font-family:inherit;resize:none;box-sizing:border-box;line-height:1.5;" placeholder="Tuliskan pesan Anda secara detail..."></textarea>
                    </div>
                    <button type="submit" id="btn-submit-ticket" style="width:100%;padding:10px;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;border-radius:10px;font-weight:700;font-size:13px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.2s;">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <style>
    @keyframes pulse-lp { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }
    #contact-widget-container.active #contact-form-card { transform:scale(1);opacity:1;pointer-events:auto; }
    #contact-widget-container.active #contact-fab { transform:rotate(90deg);background:var(--color-surface);color:var(--color-text-primary);box-shadow:0 4px 12px rgba(0,0,0,.1); }
    .contact-card-custom::-webkit-scrollbar { width: 4px; }
    .contact-card-custom::-webkit-scrollbar-track { background: transparent; }
    .contact-card-custom::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .contact-card-custom::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    <script>
    function toggleContactForm() {
        const container = document.getElementById('contact-widget-container');
        const card = document.getElementById('contact-form-card');
        const fab = document.getElementById('contact-fab');
        const icon = document.getElementById('contact-icon');
        container.classList.toggle('active');
        
        if (container.classList.contains('active')) {
            icon.className = 'fas fa-times';
            card.style.opacity = '1';
            card.style.transform = 'scale(1)';
            card.style.pointerEvents = 'auto';
            fab.style.transform = 'rotate(90deg)';
        } else {
            icon.className = 'fas fa-headset';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            card.style.pointerEvents = 'none';
            fab.style.transform = 'rotate(0deg)';
        }
    }

    // Toggle styling for floating widget recipient type
    document.querySelectorAll('.fab-rt-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('fab-org-card').style.borderColor = 'var(--color-border)';
            document.getElementById('fab-org-card').style.background = 'var(--color-surface-soft)';
            document.getElementById('fab-super-card').style.borderColor = 'var(--color-border)';
            document.getElementById('fab-super-card').style.background = 'var(--color-surface-soft)';
            const logoImg = document.querySelector('.fab-logo-img');
            if (logoImg) {
                logoImg.style.filter = 'grayscale(100%)';
                logoImg.style.opacity = '0.6';
            }

            if (this.value === 'organizer' && this.checked) {
                document.getElementById('fab-org-card').style.borderColor = 'var(--color-primary)';
                document.getElementById('fab-org-card').style.background = 'linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02))';
            } else if (this.value === 'superadmin' && this.checked) {
                document.getElementById('fab-super-card').style.borderColor = 'var(--color-primary)';
                document.getElementById('fab-super-card').style.background = 'linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02))';
                if (logoImg) {
                    logoImg.style.filter = 'none';
                    logoImg.style.opacity = '1';
                }
            }
        });
    });

    document.getElementById('contact-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-ticket');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        btn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            btn.innerHTML = '<i class="fas fa-check"></i> Terkirim';
            setTimeout(() => {
                toggleContactForm();
                this.reset();
                btn.innerHTML = originalText;
                btn.disabled = false;
                if (typeof showAlert === 'function') {
                    showAlert('Laporan Terkirim! <i class="fas fa-paper-plane" style="color:var(--grad-start);"></i>', 'Laporan Anda sudah masuk dan akan segera dihubungi oleh pihak penyelenggara.', 'success');
                } else {
                    alert('Laporan Anda sudah masuk dan akan segera dihubungi oleh pihak penyelenggara.');
                }
            }, 1000);
        })
        .catch(err => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
    </script>
    @endif

<script>
// ─── Scoring System Selector (create/edit event forms) ───
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('.scoring-radio');
    if (!radios.length) return;

    function updateCards() {
        radios.forEach(radio => {
            const card = radio.closest('label').querySelector('.scoring-option');
            if (!card) return;
            if (radio.checked) {
                card.style.border = '2px solid var(--color-primary)';
                card.style.background = '#f0fdf4';
                card.style.boxShadow = '0 4px 16px rgba(22,163,74,.15)';
            } else {
                card.style.border = '2px solid var(--color-border)';
                card.style.background = 'var(--color-surface-hover)';
                card.style.boxShadow = 'none';
            }
        });
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateCards);
        // Clicking on the card div also selects
        const card = radio.closest('label').querySelector('.scoring-option');
        if (card) {
            card.addEventListener('click', () => {
                if (!radio.checked) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change', { bubbles: true }));
                }
                updateCards();
            });
            card.style.cursor = 'pointer';
        }
    });

    updateCards(); // initial state
});

// ─── Custom Confirm Interceptor ───
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.hasAttribute('data-confirm')) {
        e.preventDefault();
        const message = form.getAttribute('data-confirm');
        showConfirm('Konfirmasi', message, 'warning').then(function(result) {
            if (result) {
                form.removeAttribute('data-confirm'); // prevent infinite loop
                form.submit();
            }
        });
    }
});

// ─── Auto-dismiss alerts ───
setTimeout(function () {
    document.querySelectorAll('.alert-success').forEach(el => {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>
@include('components.modal-confirm')

<script>
// ─── Notification System ───
const NOTIF_URL = '/api/notifications';
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

let notifPanelOpen = false;

function toggleNotifPanel() {
    const panel = document.getElementById('notif-panel');
    notifPanelOpen = !notifPanelOpen;
    panel.style.display = notifPanelOpen ? 'block' : 'none';
    if (notifPanelOpen) fetchNotifications();
}

// Close panel when clicking outside
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notif-wrapper');
    if (wrapper && !wrapper.contains(e.target) && notifPanelOpen) {
        notifPanelOpen = false;
        document.getElementById('notif-panel').style.display = 'none';
    }
});

const typeStyles = {
    success: { bg: 'rgba(22, 163, 74, 0.08)', tint: 'rgba(22, 163, 74, 0.035)', border: 'rgba(22, 163, 74, 0.2)', color: '#166534', dot: '#16a34a', fallbackIcon: 'fas fa-check-circle' },
    danger:  { bg: 'rgba(220, 38, 38, 0.08)', tint: 'rgba(220, 38, 38, 0.035)', border: 'rgba(220, 38, 38, 0.2)', color: '#991b1b', dot: '#dc2626', fallbackIcon: 'fas fa-exclamation-circle' },
    warning: { bg: 'rgba(217, 119, 6, 0.09)', tint: 'rgba(217, 119, 6, 0.035)', border: 'rgba(217, 119, 6, 0.2)', color: '#92400e', dot: '#d97706', fallbackIcon: 'fas fa-exclamation-triangle' },
    info:    { bg: 'rgba(2, 132, 199, 0.08)', tint: 'rgba(2, 132, 199, 0.035)', border: 'rgba(2, 132, 199, 0.2)', color: '#0369a1', dot: '#0284c7', fallbackIcon: 'fas fa-bell' },
};

function renderNotifications(data) {
    const list = document.getElementById('notif-list');
    const badge = document.getElementById('notif-badge');
    if (!list) return;

    badge.style.display = data.unread_count > 0 ? 'block' : 'none';

    if (!data.notifications.length) {
        list.innerHTML = `<div style="padding:36px 20px;text-align:center;">
            <div style="width:48px;height:48px;border-radius:14px;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <i class="fas fa-bell-slash" style="font-size:20px;color:var(--color-text-tertiary);"></i>
            </div>
            <p style="font-size:13px;font-weight:600;color:var(--color-text-tertiary);margin:0;">Belum ada notifikasi</p>
        </div>`;
        return;
    }

    list.innerHTML = data.notifications.map(n => {
        const s = typeStyles[n.type] || typeStyles.info;
        const unreadStyle = n.is_read ? 'background:#fff;' : `background:${s.tint};border-left:3px solid ${s.dot};`;
        const isFaIcon = n.icon && /\bfa[srldb]?\s+fa-|^fa-/.test(n.icon);
        const iconHtml = isFaIcon
            ? `<i class="${n.icon}" style="color:${s.dot};font-size:14px;"></i>`
            : `<i class="${s.fallbackIcon}" style="color:${s.dot};font-size:14px;"></i>`;
        const actionBtn = (n.action_url && n.action_label)
            ? `<a href="${n.action_url}" onclick="markRead(${n.id})" style="display:inline-flex;align-items:center;gap:4px;margin-top:6px;font-size:11.5px;font-weight:700;color:${s.dot};text-decoration:none;">${n.action_label} <i class="fas fa-arrow-right" style="font-size:10px;"></i></a>`
            : '';
        return `<div class="notif-item" data-id="${n.id}" onclick="markRead(${n.id})" style="padding:12px 16px;border-bottom:1px solid var(--color-border);cursor:pointer;transition:background .15s;${unreadStyle}">
            <div style="display:flex;gap:11px;align-items:flex-start;">
                <div style="width:34px;height:34px;background:${s.bg};border:1px solid ${s.border};border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                    ${iconHtml}
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:2px;">
                        <div style="font-size:13px;font-weight:700;color:var(--color-text-primary);line-height:1.35;">${n.title}</div>
                        ${!n.is_read ? `<span style="width:7px;height:7px;background:${s.dot};border-radius:50%;flex-shrink:0;"></span>` : ''}
                    </div>
                    <div style="font-size:12px;color:var(--color-text-secondary);line-height:1.45;">${n.body}</div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                        ${actionBtn}
                        <span style="font-size:10.5px;color:var(--color-text-tertiary);margin-top:5px;">${n.created_at}</span>
                    </div>
                </div>
            </div>
        </div>`;
    }).join('');
}

function fetchNotifications() {
    fetch(NOTIF_URL)
        .then(r => r.json())
        .then(data => renderNotifications(data))
        .catch(() => {});
}

function markRead(id) {
    const item = document.querySelector(`.notif-item[data-id="${id}"]`);
    if (item) {
        item.style.borderLeft = 'none';
        item.style.background = '';
        // Remove unread dot
        const dot = item.querySelector('span[style*="border-radius:50%"]');
        if (dot) dot.remove();
    }
    fetch(`${NOTIF_URL}/${id}/read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF_TOKEN } }).catch(() => {});
}

function markAllRead() {
    fetch(`${NOTIF_URL}/read-all`, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF_TOKEN } })
        .then(() => {
            document.getElementById('notif-badge').style.display = 'none';
            document.querySelectorAll('.notif-item').forEach(el => {
                el.style.borderLeft = 'none';
                el.style.background = '';
                const dot = el.querySelector('span[style*="border-radius:50%"]');
                if (dot) dot.remove();
            });
        }).catch(() => {});
}

// Poll for new notifications every 60 seconds (background, regardless of panel)
fetchNotifications();
setInterval(fetchNotifications, 60000);
</script>

{{-- Mobile Bottom Navbar --}}
<nav class="bottom-nav">
    <div class="bottom-nav-inner">
        @if(auth()->check() && auth()->user()->isSuperAdmin())
            <a href="{{ route('superadmin.dashboard') }}" class="bnav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('superadmin.organizers.index') }}" class="bnav-item {{ request()->routeIs('superadmin.organizers.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i><span>Organizers</span>
            </a>
            <a href="{{ route('superadmin.events.all') }}" class="bnav-item {{ request()->routeIs('superadmin.events.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i><span>Events</span>
            </a>
            <a href="{{ route('superadmin.tickets.index') }}" class="bnav-item {{ request()->routeIs('superadmin.tickets.*') ? 'active' : '' }}">
                <i class="fas fa-headset"></i><span>Kendala</span>
            </a>
        @elseif(auth()->check() && auth()->user()->isOrganizer())
            <a href="{{ route('organizer.dashboard') }}" id="mobile-tour-dashboard" class="bnav-item {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('organizer.events.index') }}" id="mobile-tour-events" class="bnav-item {{ request()->routeIs('organizer.events.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i><span>Event</span>
            </a>
            <a href="{{ route('organizer.statistik.index') }}" id="mobile-tour-statistics" class="bnav-item {{ request()->routeIs('organizer.statistik.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i><span>Statistik</span>
            </a>
            <a href="{{ route('organizer.leaderboard') }}" id="mobile-tour-leaderboard" class="bnav-item {{ request()->routeIs('organizer.leaderboard') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i><span>Klasemen</span>
            </a>
            <a href="{{ route('organizer.settings.index') }}" id="mobile-tour-settings" class="bnav-item {{ request()->routeIs('organizer.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i><span>Settings</span>
            </a>
        @elseif(auth()->check() && auth()->user()->isParticipant())
            <a href="{{ route('peserta.dashboard') }}" class="bnav-item {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('peserta.events') }}" class="bnav-item {{ request()->routeIs('peserta.events') ? 'active' : '' }}">
                <i class="fas fa-certificate"></i><span>Sertif/Raport</span>
            </a>
            <a href="{{ route('peserta.leaderboard') }}" class="bnav-item {{ request()->routeIs('peserta.leaderboard*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i><span>Leaderboard</span>
            </a>
            <a href="{{ route('peserta.tickets.index') }}" class="bnav-item {{ request()->routeIs('peserta.tickets.*') ? 'active' : '' }}">
                <i class="fas fa-comments"></i><span>Pesan</span>
            </a>
        @endif
    </div>
</nav>
<script>
    // Close sidebar if clicking outside on mobile
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        if (sidebar && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>
<script>
    NProgress.configure({ showSpinner: false, speed: 400, minimum: 0.1 });
    
    // Start NProgress when an internal link is clicked
    document.addEventListener('click', function(e) {
        let target = e.target.closest('a');
        if (!target || !target.href) return;
        
        // Only trigger on internal links that aren't empty hashes or target="_blank"
        let isInternal = target.hostname === window.location.hostname;
        let isNotAnchor = !target.href.includes('#') || target.href.split('#')[0] !== window.location.href.split('#')[0];
        let isNotNewTab = target.target !== '_blank';
        let isNotDownload = !target.hasAttribute('download');
        
        if (isInternal && isNotAnchor && isNotNewTab && isNotDownload) {
            NProgress.start();
        }
    });

    // Also handle form submissions
    document.addEventListener('submit', function(e) {
        if (!e.defaultPrevented) NProgress.start();
    });

    // Handle back/forward cache
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) NProgress.done();
    });
</script>

@stack('scripts')

@if(auth()->check() && auth()->user()->isOrganizer())
    {{-- HUBUNGI KAMI WIDGET (Organizer) --}}
    <div id="contact-widget-container" style="position:fixed;bottom:30px;right:30px;z-index:9990;font-family:'Montserrat',sans-serif;">
        @php
            $openTicketsCount = \App\Models\ParticipantTicket::where('organizer_id', auth()->id())->where('status', 'open')->count();
        @endphp
        {{-- Floating Button --}}
        <button id="contact-fab" onclick="toggleContactForm()" style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;box-shadow:0 8px 24px rgba(29,179,73,.3);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .3s cubic-bezier(.4,0,.2,1);position:relative;z-index:10;">
            <i class="fas fa-headset" style="font-size:22px;transition:.3s;" id="contact-icon"></i>
            @if($openTicketsCount > 0)
            <span style="position:absolute;top:-3px;right:-3px;background:#ef4444;color:#fff;font-size:10px;font-weight:900;padding:2px 6px;border-radius:10px;border:2px solid #fff;">{{ $openTicketsCount }}</span>
            @endif
        </button>

        {{-- Contact Form --}}
        <div id="contact-form-card" class="contact-card-custom" style="position:absolute;bottom:70px;right:0;width:320px;max-height:calc(100vh - 100px);overflow-y:auto;background:#fff;border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,.18);border:1px solid var(--color-border);transform-origin:bottom right;transform:scale(0.8);opacity:0;pointer-events:none;transition:all .3s cubic-bezier(.4,0,.2,1);">
            <div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));padding:14px 16px;color:#fff;position:relative;border-radius:20px 20px 0 0;">
                <div style="position:absolute;top:-20px;right:-20px;width:70px;height:70px;background:rgba(255,255,255,.05);border-radius:50%;"></div>
                <div style="display:flex;align-items:center;justify-content:space-between;position:relative;z-index:2;">
                    <div>
                        <h4 style="font-size:15px;font-weight:800;margin:0 0 3px;display:flex;align-items:center;gap:7px;">
                            <i class="fas fa-headset" style="color:var(--grad-start);"></i> Pusat Bantuan
                        </h4>
                        <p style="font-size:11px;color:rgba(255,255,255,.6);margin:0;">Kelola tiket peserta atau hubungi Developer.</p>
                    </div>
                </div>
            </div>
            <div style="padding:14px 16px;">
                <a href="{{ route('organizer.tickets.index') }}" style="display:flex;align-items:center;gap:12px;padding:12px;background:linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02));border:1px solid var(--color-primary);border-radius:12px;text-decoration:none;color:var(--color-text-primary);margin-bottom:16px;transition:.2s;">
                    <div style="width:36px;height:36px;background:var(--color-primary);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:13px;font-weight:800;">Inbox Peserta</div>
                        <div style="font-size:11px;color:var(--color-text-tertiary);">Lihat dan balas kendala peserta</div>
                    </div>
                    @if($openTicketsCount > 0)
                    <span style="background:var(--color-danger);color:#fff;font-size:10px;font-weight:800;padding:2px 8px;border-radius:100px;">{{ $openTicketsCount }} Baru</span>
                    @endif
                </a>

                <hr style="border-top:1px dashed var(--color-border);margin:0 0 16px 0;">

                <h5 style="font-size:12px;font-weight:800;color:var(--color-text-primary);margin-bottom:12px;"><i class="fas fa-envelope"></i> Hubungi Developer (E-TestGo)</h5>
                
                <form id="org-contact-form" action="{{ route('organizer.tickets.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:8px;">
                        <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:2px;">Keperluan</label>
                        <select name="needs" required style="width:100%;padding:8px 10px;border:1px solid var(--color-border);border-radius:8px;font-size:12px;font-family:inherit;background:#fff;box-sizing:border-box;">
                            <option value="Bantuan Teknis">Bantuan Teknis</option>
                            <option value="Laporan Bug / Error">Laporan Bug / Error</option>
                            <option value="Permintaan Fitur">Permintaan Fitur</option>
                            <option value="Kendala Pembayaran">Kendala Pembayaran</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:2px;">Pesan Anda</label>
                        <textarea name="message" required rows="3" style="width:100%;padding:8px 10px;border:1px solid var(--color-border);border-radius:8px;font-size:12px;font-family:inherit;resize:none;box-sizing:border-box;" placeholder="Deskripsikan masalah atau kebutuhan Anda..."></textarea>
                    </div>
                    <button type="submit" id="btn-org-submit-ticket" style="width:100%;padding:10px;background:var(--color-text-primary);color:#fff;border:none;border-radius:8px;font-weight:700;font-size:13px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.2s;">
                        <i class="fas fa-paper-plane"></i> Kirim ke Developer
                    </button>
                </form>
            </div>
        </div>
    </div>
    <style>
        @media(max-width: 768px) { #contact-widget-container { bottom: 90px !important; right: 20px !important; } }
    </style>
    <script>
    function toggleContactForm() {
        const container = document.getElementById('contact-widget-container');
        const card = document.getElementById('contact-form-card');
        const fab = document.getElementById('contact-fab');
        const icon = document.getElementById('contact-icon');
        container.classList.toggle('active');
        
        if (container.classList.contains('active')) {
            icon.className = 'fas fa-times';
            card.style.opacity = '1';
            card.style.transform = 'scale(1)';
            card.style.pointerEvents = 'auto';
            fab.style.transform = 'rotate(90deg)';
        } else {
            icon.className = 'fas fa-headset';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            card.style.pointerEvents = 'none';
            fab.style.transform = 'rotate(0deg)';
        }
    }

    document.getElementById('org-contact-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-org-submit-ticket');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        btn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                btn.innerHTML = '<i class="fas fa-check"></i> Terkirim!';
                btn.style.background = 'var(--color-success)';
                this.reset();
                setTimeout(() => {
                    toggleContactForm();
                    btn.innerHTML = originalText;
                    btn.style.background = '';
                    btn.disabled = false;
                }, 2000);
            }
        })
        .catch(err => {
            btn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gagal';
            btn.style.background = 'var(--color-danger)';
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '';
                btn.disabled = false;
            }, 3000);
        });
    });
    </script>
@endif

{{-- PWA Install Prompt --}}
<div id="pwa-install-banner" style="display:none;position:fixed;bottom:20px;left:50%;transform:translateX(-50%);z-index:99999;background:#fff;border-radius:16px;box-shadow:0 8px 32px rgba(0,0,0,.15);padding:16px 20px;max-width:420px;width:calc(100% - 32px);animation:pwaSlideUp .4s ease;">
    <style>@keyframes pwaSlideUp{from{transform:translateX(-50%) translateY(100px);opacity:0}to{transform:translateX(-50%) translateY(0);opacity:1}}</style>
    <div style="display:flex;align-items:center;gap:14px;">
        @php
            $appIcon = \App\Models\WebSetting::get('app_icon');
            $pwaIcon = $appIcon ? asset('storage/' . $appIcon) : asset('images/logo.png');
        @endphp
        <img src="{{ $pwaIcon }}" alt="{{ \App\Models\WebSetting::get('site_name', 'E-TestGo') }}" style="width:44px;height:44px;border-radius:12px;flex-shrink:0;object-fit:cover;">
        <div style="flex:1;min-width:0;">
            <div style="font-weight:800;font-size:14px;color:#0f172a;">Install {{ \App\Models\WebSetting::get('site_name', 'E-TestGo') }}</div>
            <div style="font-size:12px;color:#64748b;margin-top:2px;">Akses lebih cepat langsung dari layar utama</div>
        </div>
        <button onclick="dismissPWA()" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:18px;padding:4px;flex-shrink:0;"><i class="fas fa-times"></i></button>
    </div>
    <div style="display:flex;gap:10px;margin-top:12px;">
        <button onclick="dismissPWA()" style="flex:1;background:#f1f5f9;color:#64748b;border:none;border-radius:10px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;">Nanti Saja</button>
        <button id="pwa-install-btn" onclick="installPWA()" style="flex:1;background:linear-gradient(135deg,#1db349,#a5cf36);color:#fff;border:none;border-radius:10px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(29,179,73,.25);"><i class="fas fa-download" style="margin-right:6px;"></i>Install</button>
    </div>
</div>

<script>
// Service Worker Registration
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').then(reg => {
            console.log('SW registered:', reg.scope);
        }).catch(err => console.log('SW error:', err));
    });
}

// PWA Install Prompt
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    // Show banner if not dismissed recently
    if (!localStorage.getItem('pwa-dismissed') || Date.now() - parseInt(localStorage.getItem('pwa-dismissed')) > 86400000) {
        setTimeout(() => {
            document.getElementById('pwa-install-banner').style.display = 'block';
        }, 3000);
    }
});

function installPWA() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choice) => {
            if (choice.outcome === 'accepted') {
                console.log('PWA installed');
            }
            deferredPrompt = null;
            document.getElementById('pwa-install-banner').style.display = 'none';
        });
    }
}

function dismissPWA() {
    document.getElementById('pwa-install-banner').style.display = 'none';
    localStorage.setItem('pwa-dismissed', Date.now().toString());
}

// iOS install guidance
if (/iPhone|iPad|iPod/.test(navigator.userAgent) && !navigator.standalone) {
    if (!localStorage.getItem('pwa-dismissed') || Date.now() - parseInt(localStorage.getItem('pwa-dismissed')) > 86400000) {
        setTimeout(() => {
            const banner = document.getElementById('pwa-install-banner');
            banner.style.display = 'block';
            document.getElementById('pwa-install-btn').innerHTML = '<i class="fas fa-share-alt" style="margin-right:6px;"></i>Cara Install';
            document.getElementById('pwa-install-btn').onclick = function() {
                alert('Untuk menginstall E-TestGo di iPhone/iPad:\n\n1. Ketuk tombol Share (ikon kotak dengan panah ke atas)\n2. Scroll ke bawah dan pilih "Add to Home Screen"\n3. Ketuk "Add"');
            };
        }, 3000);
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Peserta Tour Modal - di sini agar position:fixed tidak terpengaruh parent container --}}
@if(auth()->check() && auth()->user()->isOrganizer())
<div id="pesertaTourModal" onclick="if(event.target===this)this.style.display='none'" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;width:100vw;height:100vh;z-index:999999;background:rgba(0,0,0,.6);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:24px;padding:36px 32px;max-width:460px;width:calc(100% - 32px);box-shadow:0 32px 64px rgba(0,0,0,.25);position:relative;margin:auto;">
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:72px;height:72px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:22px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fas fa-user-graduate" style="font-size:30px;color:#16a34a;"></i>
            </div>
            <h3 style="font-size:20px;font-weight:900;color:#111827;margin-bottom:8px;">✅ Panduan Peserta Diaktifkan!</h3>
            <p style="font-size:13px;color:#6b7280;line-height:1.6;">Panduan interaktif sudah aktif untuk semua peserta dan akan berjalan saat mereka membuka dashboard.</p>
        </div>
        <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:16px;padding:18px 20px;margin-bottom:24px;">
            <div style="font-size:13px;font-weight:800;color:#166534;margin-bottom:10px;"><i class="fas fa-bullhorn" style="margin-right:8px;"></i>Instruksikan peserta untuk refresh:</div>
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:8px;">
                <div style="background:#fff;border:1px solid #86efac;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:700;color:#166534;display:flex;align-items:center;gap:10px;">
                    <i class="fas fa-keyboard" style="color:#16a34a;width:14px;"></i>
                    <span>Windows / Linux: <kbd style="background:#dcfce7;padding:2px 8px;border-radius:6px;font-size:11px;border:1px solid #86efac;">Ctrl + Shift + R</kbd></span>
                </div>
                <div style="background:#fff;border:1px solid #86efac;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:700;color:#166534;display:flex;align-items:center;gap:10px;">
                    <i class="fab fa-apple" style="color:#16a34a;width:14px;"></i>
                    <span>Mac: <kbd style="background:#dcfce7;padding:2px 8px;border-radius:6px;font-size:11px;border:1px solid #86efac;">⌘ + Shift + R</kbd></span>
                </div>
                <div style="background:#fff;border:1px solid #86efac;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:700;color:#166534;display:flex;align-items:center;gap:10px;">
                    <i class="fas fa-mobile-alt" style="color:#16a34a;width:14px;"></i>
                    <span>Mobile: Tarik halaman ke bawah untuk refresh</span>
                </div>
            </div>
        </div>
        <button onclick="document.getElementById('pesertaTourModal').style.display='none'" style="width:100%;padding:14px;background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;border:none;border-radius:14px;font-size:15px;font-weight:800;cursor:pointer;">
            <i class="fas fa-check" style="margin-right:8px;"></i>Mengerti, Tutup
        </button>
    </div>
</div>
@endif

</body>
</html>
