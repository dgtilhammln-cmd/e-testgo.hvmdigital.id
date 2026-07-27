@extends('layouts.app')
@section('title', 'Live Leaderboard — Penyelenggara')
@section('page-title', 'Live Leaderboard')

@section('sidebar')
    <a href="{{ route('organizer.leaderboard') }}" class="nav-item active">
        <i class="fas fa-trophy"></i> Leaderboard
    </a>
@endsection

@section('content')

{{-- Page Header --}}
<div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:20px;padding:28px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-40px;right:60px;width:100px;height:100px;background:rgba(255,255,255,.04);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;">
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);padding:5px 14px;border-radius:100px;margin-bottom:12px;">
            <span style="width:8px;height:8px;background:#4ade80;border-radius:50%;display:inline-block;animation:pulse 1.5s infinite;"></span>
            <span style="color:#fff;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Live Sync</span>
        </div>
        <h1 style="font-size:26px;font-weight:900;color:#fff;margin-bottom:6px;">Klasemen & Leaderboard</h1>
        <p style="color:rgba(255,255,255,.65);font-size:13px;">Sinkronisasi real-time. Diperbarui setiap 30 detik secara otomatis.</p>
    </div>
</div>

{{-- EVENT LIST --}}
<style>
  .lb-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:28px; }
  @media(min-width:769px) { .lb-grid { grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:24px; } }
  .lb-card { display:block;height:220px;border-radius:18px;position:relative;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,.1);transition:transform 0.3s;text-decoration:none; }
  @media(min-width:769px) { .lb-card { height:320px;border-radius:24px; } }
  .lb-card:hover { transform:translateY(-4px); }
  .lb-card-title { font-size:14px;font-weight:800;color:#fff;margin-bottom:5px;line-height:1.3; }
  @media(min-width:769px) { .lb-card-title { font-size:20px;margin-bottom:8px; } }
</style>
@if($allEvents->isNotEmpty())
<div class="lb-grid">
    @foreach($allEvents as $ev)
    <a href="{{ $ev->scoring_system === 'point' ? route('organizer.events.leaderboard', $ev) : route('organizer.events.bracket', $ev) }}" class="lb-card">
        <div class="card-bg" style="position:absolute;inset:0;background:{{ $ev->poster_image ? 'url('.asset('storage/'.$ev->poster_image).')' : 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' }} center/cover;transition:transform 0.5s;"></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.5) 50%, rgba(0,0,0,0.1) 100%);"></div>
        
        <div style="position:absolute;top:12px;left:12px;">
            <div style="width:36px;height:36px;background:var(--grad-start);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;box-shadow:0 4px 10px rgba(29,179,73,0.4);">
                @if($ev->scoring_system === 'point')
                    <i class="fas fa-list-ol"></i>
                @else
                    <i class="fas fa-sitemap"></i>
                @endif
            </div>
        </div>
        
        <div style="position:absolute;top:10px;right:10px;">
            <span style="background:rgba(0,0,0,0.4);backdrop-filter:blur(8px);color:#fff;padding:3px 8px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;gap:4px;">
                @if(in_array($ev->status, ['ongoing', 'published']))
                    <i class="fas fa-circle" style="font-size:7px;color:#4ade80;animation:pulse-lp 1.5s infinite;"></i> Live
                @else
                    <i class="fas fa-circle" style="font-size:7px;color:#94a3b8;"></i> Selesai
                @endif
            </span>
        </div>
        
        <div style="position:absolute;bottom:14px;left:14px;right:14px;">
            <h3 class="lb-card-title">{{ $ev->name }}</h3>
            <p style="font-size:11px;color:rgba(255,255,255,0.75);margin-bottom:10px;display:flex;align-items:center;gap:4px;">
                <i class="far fa-calendar-alt"></i> {{ $ev->start_date->format('d M Y') }}
            </p>
            <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(255,255,255,0.1);padding-top:10px;">
                <div style="font-size:11px;font-weight:700;color:#fff;display:flex;align-items:center;gap:4px;">
                    <i class="fas fa-users" style="color:#4ade80;"></i> {{ $ev->participants_count ?? 0 }} Peserta
                </div>
                <div style="font-size:11px;font-weight:800;color:#4ade80;display:flex;align-items:center;gap:3px;text-transform:uppercase;letter-spacing:1px;">
                    Lihat <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </a>
    @endforeach
</div>
@else
<div style="background:var(--color-surface);border-radius:20px;padding:60px 40px;text-align:center;border:2px dashed var(--color-border);margin-bottom:28px;">
    <i class="fas fa-calendar-times" style="font-size:48px;color:var(--color-text-tertiary);margin-bottom:16px;display:block;"></i>
    <h3 style="font-size:18px;font-weight:800;color:var(--color-text-secondary);margin-bottom:8px;">Belum Ada Event</h3>
    <p style="color:var(--color-text-tertiary);font-size:14px;">Buat event terlebih dahulu untuk melihat leaderboard.</p>
</div>
@endif



<style>
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }
</style>

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@include('components.id-card-modal')

@endsection
