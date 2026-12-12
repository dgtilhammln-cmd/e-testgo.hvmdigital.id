@extends('layouts.app')
@section('title', 'Leaderboard Saya')
@section('page-title', 'Leaderboard & Riwayat')

@section('content')

{{-- Minimalist Page Header --}}
<div class="plb-header">
    <div>
        <div class="plb-live-pill">
            <span class="plb-dot"></span> Live Realtime
        </div>
        <h1 class="plb-title">Klasemen Saya</h1>
        <p class="plb-sub">Posisi terkini dan riwayat event yang Anda ikuti.</p>
    </div>
</div>

{{-- EVENT LIST --}}
@if($allParticipations->isNotEmpty())
<div class="plb-grid">
    @foreach($allParticipations as $p)
    @php
        $ev = $p->event;
        $isLive = in_array($ev->status, ['ongoing', 'published']);
    @endphp
    <a href="{{ $ev->scoring_system === 'point' ? route('peserta.leaderboard.event', $ev) : route('peserta.bracket.show', $ev) }}" class="plb-card">
        <div class="plb-card-top">
            <div class="plb-icon">
                @if($ev->poster_image)
                    <img src="{{ asset('storage/'.$ev->poster_image) }}" alt="{{ $ev->name }}">
                @elseif($ev->scoring_system === 'point')
                    <i class="fas fa-list-ol"></i>
                @else
                    <i class="fas fa-sitemap"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;">
                <div class="plb-meta-row">
                    <span class="plb-status {{ $isLive ? 'is-live' : 'is-done' }}">
                        <i class="fas fa-circle"></i> {{ $isLive ? 'Live' : 'Selesai' }}
                    </span>
                    <span class="plb-date"><i class="far fa-calendar-alt"></i> {{ $ev->start_date->format('d M Y') }}</span>
                </div>
                <h3 class="plb-card-title">{{ $ev->name }}</h3>
            </div>
        </div>
        <div class="plb-card-foot">
            <span class="plb-code"><i class="fas fa-hashtag"></i> {{ $p->participant_code }}</span>
            <span class="plb-link">Lihat Klasemen <i class="fas fa-arrow-right"></i></span>
        </div>
    </a>
    @endforeach
</div>
@else
<div style="background:var(--color-surface);border-radius:16px;padding:36px 24px;text-align:center;border:1.5px dashed var(--color-border);margin-bottom:20px;">
    <i class="fas fa-trophy" style="font-size:32px;color:var(--color-text-tertiary);margin-bottom:10px;display:block;"></i>
    <h3 style="font-size:16px;font-weight:800;color:var(--color-text-secondary);margin-bottom:6px;">Belum ada riwayat event</h3>
    <p style="color:var(--color-text-tertiary);font-size:12.5px;margin:0;">Anda belum mengikuti event apapun, atau event belum di-publish oleh penyelenggara.</p>
</div>
@endif

<style>
    .plb-header {
        margin-bottom: 18px;
    }
    .plb-live-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(29, 179, 73, 0.1);
        color: var(--color-primary);
        padding: 3px 10px;
        border-radius: 100px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }
    .plb-dot {
        width: 7px;
        height: 7px;
        background: var(--color-primary);
        border-radius: 50%;
        display: inline-block;
        animation: pulse 1.5s infinite;
    }
    .plb-title {
        font-size: 24px;
        font-weight: 900;
        color: var(--color-text-primary);
        letter-spacing: -.4px;
        margin: 0 0 3px;
    }
    .plb-sub {
        font-size: 13px;
        color: var(--color-text-tertiary);
        margin: 0;
    }
    .plb-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .plb-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 14px;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        transition: transform .18s, box-shadow .18s, border-color .18s;
        overflow: hidden;
    }
    .plb-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
        border-color: rgba(29, 179, 73, .35);
    }
    .plb-card-top {
        padding: 14px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .plb-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        overflow: hidden;
    }
    .plb-icon img { width: 100%; height: 100%; object-fit: cover; }
    .plb-meta-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }
    .plb-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 100px;
        text-transform: uppercase;
    }
    .plb-status i { font-size: 6px; }
    .plb-status.is-live { background: #dcfce7; color: #15803d; }
    .plb-status.is-done { background: #f1f5f9; color: #475569; }
    .plb-date { font-size: 11px; color: var(--color-text-tertiary); font-weight: 600; }
    .plb-card-title {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
        color: var(--color-text-primary);
        line-height: 1.35;
    }
    .plb-card-foot {
        padding: 9px 14px;
        border-top: 1px solid var(--color-border);
        background: var(--color-surface-soft);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .plb-code {
        font-size: 11.5px;
        font-family: monospace;
        font-weight: 700;
        color: var(--color-text-secondary);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .plb-code i { color: var(--color-primary); font-size: 10px; }
    .plb-link {
        font-size: 12px;
        font-weight: 800;
        color: var(--color-primary);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    @media (max-width: 768px) {
        .plb-title { font-size: 20px; }
        .plb-sub { font-size: 12px; }
        .plb-grid { grid-template-columns: 1fr; gap: 10px; }
        .plb-card-top { padding: 12px; gap: 10px; }
        .plb-icon { width: 38px; height: 38px; font-size: 15px; }
        .plb-card-title { font-size: 13.5px; }
        .plb-card-foot { padding: 8px 12px; }
    }
</style>

{{-- HISTORY --}}
<div class="card" style="border-radius:20px;overflow:hidden;width:100%;">
    <div class="card-header" style="border-bottom:1px solid var(--color-border);padding-bottom:16px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <i class="fas fa-history" style="color:var(--color-primary);font-size:16px;"></i>
            <h3 class="card-title" style="margin:0;">Riwayat Keikutsertaan</h3>
        </div>
        <span style="font-size:12px;color:var(--color-text-tertiary);background:var(--color-surface-soft);padding:4px 10px;border-radius:100px;">{{ $allParticipations->count() }} event</span>
    </div>
    
    <div style="padding:16px;">
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($allParticipations as $p)
            @php
                $ev = $p->event;
                $statusLabel = ['active'=>['success','Aktif'],'disqualified'=>['danger','Tereliminasi'],'registered'=>['warning','Terdaftar'],'completed'=>['info','Selesai']];
                $sl = $statusLabel[$p->status] ?? ['default',$p->status];
            @endphp
            <div style="background:var(--color-surface);border:1px solid var(--color-border);border-radius:16px;padding:16px;display:flex;flex-direction:column;gap:12px;box-shadow:0 2px 8px rgba(0,0,0,0.02);">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                    <div>
                        <div style="font-weight:800;color:var(--color-text-primary);font-size:15px;line-height:1.3;margin-bottom:4px;">{{ $ev->name }}</div>
                        <div style="font-size:12px;color:var(--color-text-tertiary);display:flex;align-items:center;gap:6px;">
                            <i class="far fa-calendar-alt"></i> {{ $ev->start_date->format('d M Y') }}
                        </div>
                    </div>
                    <span class="badge badge-{{ $sl[0] }}" style="white-space:nowrap;">{{ $sl[1] }}</span>
                </div>
                
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <span style="font-size:11px;font-family:monospace;background:var(--color-surface-soft);padding:4px 8px;border-radius:6px;color:var(--color-text-secondary);border:1px solid var(--color-border);">
                        <i class="fas fa-hashtag" style="color:var(--color-text-tertiary);"></i> {{ $p->participant_code }}
                    </span>
                    <span style="font-size:11px;background:var(--color-surface-soft);padding:4px 8px;border-radius:6px;color:var(--color-text-secondary);border:1px solid var(--color-border);">
                        <i class="fas fa-layer-group" style="color:var(--color-text-tertiary);"></i> {{ $ev->category ?? 'Umum' }}
                    </span>
                    <span style="background:{{ $ev->scoring_system==='point'?'var(--color-accent-light)':'#fef3c7' }};color:{{ $ev->scoring_system==='point'?'var(--color-primary)':'#d97706' }};padding:4px 8px;border-radius:6px;font-size:11px;font-weight:700;white-space:nowrap;">
                        {{ $ev->scoring_system === 'point' ? 'Poin' : 'Kualifikasi' }}
                    </span>
                </div>
                
                <div style="border-top:1px dashed var(--color-border);padding-top:12px;display:flex;justify-content:flex-end;">
                    @if($p->status === 'disqualified')
                        <span style="font-size:12px;color:var(--color-text-tertiary);font-weight:600;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-heart" style="color:#ef4444;"></i> Tetap Semangat!
                        </span>
                    @elseif($ev->leaderboard_visible && $ev->scoring_system === 'point')
                        <a href="{{ route('peserta.leaderboard.event', $ev) }}" style="color:var(--color-primary);font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px;background:var(--color-accent-light);padding:6px 14px;border-radius:100px;">
                            <i class="fas fa-trophy"></i> Lihat Klasemen
                        </a>
                    @else
                        <a href="{{ route('peserta.dashboard') }}" style="color:var(--color-primary);font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px;background:var(--color-surface-hover);padding:6px 14px;border-radius:100px;">
                            Dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@include('components.id-card-modal')

@endsection
