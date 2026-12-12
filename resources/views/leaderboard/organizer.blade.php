@extends('layouts.app')
@section('title', 'Live Leaderboard - Penyelenggara')
@section('page-title', 'Leaderboard')

@section('content')

{{-- Minimalist Top Bar --}}
<div class="olb-topbar">
    <span class="olb-heading">Klasemen &amp; Leaderboard</span>
    <span class="olb-count">{{ $allEvents->count() }} Event</span>
</div>

{{-- EVENT LIST --}}
@if($allEvents->isNotEmpty())
<div class="olb-grid">
    @foreach($allEvents as $ev)
    @php $isLive = in_array($ev->status, ['ongoing', 'published']); @endphp
    <a href="{{ $ev->scoring_system === 'point' ? route('organizer.events.leaderboard', $ev) : route('organizer.events.bracket', $ev) }}" class="olb-card">
        <div class="olb-card-top">
            <div class="olb-icon">
                @if($ev->poster_image)
                    <img src="{{ asset('storage/'.$ev->poster_image) }}" alt="{{ $ev->name }}">
                @elseif($ev->scoring_system === 'point')
                    <i class="fas fa-list-ol"></i>
                @else
                    <i class="fas fa-sitemap"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;">
                <div class="olb-meta">
                    <span class="olb-status {{ $isLive ? 'is-live' : 'is-done' }}">
                        <i class="fas fa-circle"></i> {{ $isLive ? 'Live' : 'Selesai' }}
                    </span>
                    <span class="olb-date"><i class="far fa-calendar-alt"></i> {{ $ev->start_date->format('d M Y') }}</span>
                </div>
                <h3 class="olb-title">{{ $ev->name }}</h3>
            </div>
        </div>
        <div class="olb-card-foot">
            <span class="olb-participants">
                <i class="fas fa-users"></i> <strong>{{ $ev->participants_count ?? 0 }}</strong> Peserta
            </span>
            <span class="olb-link">
                Lihat <i class="fas fa-arrow-right"></i>
            </span>
        </div>
    </a>
    @endforeach
</div>
@else
<div style="background:var(--color-surface);border-radius:16px;padding:40px 24px;text-align:center;border:1.5px dashed var(--color-border);">
    <i class="fas fa-trophy" style="font-size:32px;color:var(--color-text-tertiary);margin-bottom:10px;display:block;"></i>
    <h3 style="font-size:16px;font-weight:800;color:var(--color-text-secondary);margin-bottom:4px;">Belum Ada Event</h3>
    <p style="color:var(--color-text-tertiary);font-size:12.5px;margin:0;">Buat event terlebih dahulu untuk melihat leaderboard.</p>
</div>
@endif

<style>
    .olb-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .olb-heading {
        font-size: 16px;
        font-weight: 800;
        color: var(--color-text-primary);
        letter-spacing: -0.2px;
    }
    .olb-count {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--color-primary);
        background: rgba(29, 179, 73, 0.1);
        padding: 4px 10px;
        border-radius: 100px;
    }
    .olb-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 12px;
    }
    .olb-card {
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
    .olb-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
        border-color: rgba(29, 179, 73, .35);
    }
    .olb-card-top {
        padding: 13px 14px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .olb-icon {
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
    .olb-icon img { width: 100%; height: 100%; object-fit: cover; }
    .olb-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }
    .olb-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 100px;
        text-transform: uppercase;
    }
    .olb-status i { font-size: 6px; }
    .olb-status.is-live { background: #dcfce7; color: #15803d; }
    .olb-status.is-done { background: #f1f5f9; color: #475569; }
    .olb-date { font-size: 11px; color: var(--color-text-tertiary); font-weight: 600; }
    .olb-title {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
        color: var(--color-text-primary);
        line-height: 1.35;
    }
    .olb-card-foot {
        padding: 9px 14px;
        border-top: 1px solid var(--color-border);
        background: var(--color-surface-soft);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .olb-participants {
        font-size: 12px;
        color: var(--color-text-secondary);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .olb-participants i { color: var(--color-primary); font-size: 11px; }
    .olb-participants strong { font-weight: 800; color: var(--color-text-primary); }
    .olb-link {
        font-size: 12px;
        font-weight: 800;
        color: var(--color-primary);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    @media (max-width: 768px) {
        .olb-grid { grid-template-columns: 1fr; gap: 10px; }
        .olb-card-top { padding: 12px; gap: 10px; }
        .olb-icon { width: 38px; height: 38px; font-size: 15px; }
        .olb-title { font-size: 13.5px; }
        .olb-card-foot { padding: 8px 12px; }
    }
</style>

@endsection
