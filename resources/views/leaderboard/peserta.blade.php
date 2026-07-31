@extends('layouts.app')
@section('title', 'Leaderboard Saya')
@section('page-title', 'Leaderboard & Riwayat')

@section('content')

{{-- Header Banner --}}
<div class="mobile-p-4 mobile-stack" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:20px;padding:24px;margin-bottom:24px;position:relative;overflow:hidden;display:flex;align-items:center;gap:16px;">
    <div style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;">
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);padding:5px 14px;border-radius:100px;margin-bottom:12px;">
            <span style="width:8px;height:8px;background:#4ade80;border-radius:50%;display:inline-block;animation:pulse 1.5s infinite;"></span>
            <span style="color:#fff;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Live Realtime</span>
        </div>
        <h1 style="font-size:24px;font-weight:900;color:#fff;margin-bottom:6px;line-height:1.2;">Klasemen Saya</h1>
        <p class="mobile-text-sm" style="color:rgba(255,255,255,.65);font-size:13px;line-height:1.4;">Posisi terkini dan riwayat event yang pernah Anda ikuti.</p>
    </div>
</div>

{{-- EVENT LIST --}}
@if($allParticipations->isNotEmpty())
<div class="grid grid-3" style="margin-bottom:28px;">
    @foreach($allParticipations as $p)
    @php
        $ev = $p->event;
    @endphp
    <a href="{{ $ev->scoring_system === 'point' ? route('peserta.leaderboard.event', $ev) : route('peserta.bracket.show', $ev) }}" class="event-leaderboard-card" style="display:block;height:380px;border-radius:24px;position:relative;overflow:hidden;box-shadow:0 12px 32px rgba(0,0,0,0.1);transition:transform 0.3s;text-decoration:none;">
        <div class="card-bg" style="position:absolute;inset:0;background:{{ $ev->poster_image ? 'url('.asset('storage/'.$ev->poster_image).')' : 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' }} center/cover;transition:transform 0.5s;"></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.5) 50%, rgba(0,0,0,0.1) 100%);"></div>
        
        <div style="position:absolute;top:24px;left:24px;">
            <div style="width:48px;height:48px;background:var(--grad-start);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;box-shadow:0 8px 16px rgba(29,179,73,0.4);">
                @if($ev->scoring_system === 'point')
                    <i class="fas fa-list-ol"></i>
                @else
                    <i class="fas fa-sitemap"></i>
                @endif
            </div>
        </div>
        
        <div style="position:absolute;top:24px;right:24px;">
            <span style="background:rgba(0,0,0,0.3);backdrop-filter:blur(8px);color:#fff;padding:6px 12px;border-radius:100px;font-size:12px;font-weight:700;border:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;gap:6px;">
                @if(in_array($ev->status, ['ongoing', 'published']))
                    <i class="fas fa-circle" style="font-size:8px;color:#4ade80;animation:pulse-lp 1.5s infinite;"></i> Live
                @else
                    <i class="fas fa-circle" style="font-size:8px;color:#94a3b8;"></i> Selesai
                @endif
            </span>
        </div>
        
        <div style="position:absolute;bottom:24px;left:24px;right:24px;">
            <h3 style="font-size:20px;font-weight:800;color:#fff;margin-bottom:8px;line-height:1.3;text-shadow:0 2px 4px rgba(0,0,0,0.5);">{{ $ev->name }}</h3>
            <p style="font-size:12px;color:rgba(255,255,255,0.8);margin-bottom:20px;display:flex;align-items:center;gap:6px;">
                <i class="far fa-calendar-alt"></i> {{ $ev->start_date->format('d M Y') }}
            </p>
            <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(255,255,255,0.1);padding-top:16px;">
                <div style="font-size:12px;font-weight:700;color:#fff;display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.1);padding:4px 10px;border-radius:8px;">
                    <i class="fas fa-hashtag" style="color:#4ade80;"></i> {{ $p->participant_code }}
                </div>
                <div style="font-size:12px;font-weight:800;color:#4ade80;display:flex;align-items:center;gap:4px;text-transform:uppercase;letter-spacing:1px;">
                    Lihat <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </a>
    @endforeach
</div>
@else
<div style="background:var(--color-surface);border-radius:20px;padding:48px 40px;text-align:center;border:2px dashed var(--color-border);margin-bottom:28px;">
    <i class="fas fa-trophy" style="font-size:40px;color:var(--color-text-tertiary);margin-bottom:14px;display:block;"></i>
    <h3 style="font-size:17px;font-weight:800;color:var(--color-text-secondary);margin-bottom:8px;">Belum ada riwayat event</h3>
    <p style="color:var(--color-text-tertiary);font-size:13px;">Anda belum mengikuti event apapun, atau event belum di-publish oleh penyelenggara.</p>
</div>
@endif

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
