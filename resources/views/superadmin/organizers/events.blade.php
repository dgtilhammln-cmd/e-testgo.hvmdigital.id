@extends('layouts.app')
@section('title', 'Semua Event')
@section('content')

<div class="header-container" style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem;">Semua Event di Platform</h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Pantau seluruh event yang dibuat oleh semua penyelenggara (Organizer).</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h3 style="font-size: 1.1rem; font-weight: 700; margin: 0;">Daftar Semua Event</h3>
        
        <form action="{{ route('superadmin.events.all') }}" method="GET" style="display: flex; gap: 0.5rem;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama event..." class="form-input" style="padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--color-border); font-size: 0.875rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Cari</button>
            @if(request('q'))
                <a href="{{ route('superadmin.events.all') }}" class="btn" style="padding: 0.5rem 1rem; background: #F1F5F9; color: #475569;">Reset</a>
            @endif
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 1px solid var(--color-border);">
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Nama Event</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Penyelenggara</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Tipe Scoring</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Babak</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Peserta</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Tgl Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 1rem;">
                        <div style="font-weight: 700; color: var(--color-text); font-size: 0.9rem; margin-bottom: 4px;">{{ $event->name }}</div>
                        <div style="font-size: 0.75rem; color: #64748B;">/leaderboard/{{ $event->slug }}</div>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('superadmin.organizers.show', $event->organizer) }}" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--color-text); transition: 0.2s;" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text)'">
                            @if($event->organizer->avatar_path)
                            <img src="{{ $event->organizer->getAvatarUrl() }}" alt="Avatar" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                            @else
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: #E2E8F0; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.7rem; color: #64748B;">
                                {{ substr($event->organizer->name, 0, 1) }}
                            </div>
                            @endif
                            <span style="font-size: 0.85rem; font-weight: 600;">{{ $event->organizer->name }}</span>
                        </a>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($event->isQualificationSystem())
                        <span style="background: #EFF6FF; color: #3B82F6; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">Gugur</span>
                        @else
                        <span style="background: #F8FAFC; color: #475569; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">Poin</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center; font-weight: 700; color: var(--color-text);">
                        {{ number_format($event->rounds_count) }}
                    </td>
                    <td style="padding: 1rem; text-align: center; font-weight: 700; color: var(--color-text);">
                        {{ number_format($event->participants_count) }}
                    </td>
                    <td style="padding: 1rem; font-size: 0.8rem; color: #64748B;">
                        {{ $event->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 3rem; text-align: center; color: #94A3B8;">
                        <p style="margin: 0; font-weight: 600;">Belum ada event yang dibuat di platform ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($events->hasPages())
    <div style="padding-top: 1.5rem; border-top: 1px solid #F1F5F9; margin-top: 1rem;">
        {{ $events->links() }}
    </div>
    @endif
</div>

@endsection
