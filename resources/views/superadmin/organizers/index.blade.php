@extends('layouts.app')
@section('title', 'Semua Organizer')
@section('content')

<div class="header-container" style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem;">Organizer Management</h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Kelola semua akun penyelenggara (Organizer) di platform E-TestGo.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h3 style="font-size: 1.1rem; font-weight: 700; margin: 0;">Daftar Semua Organizer</h3>
        
        <form action="{{ route('superadmin.organizers.index') }}" method="GET" style="display: flex; gap: 0.5rem;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="form-input" style="padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--color-border); font-size: 0.875rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Cari</button>
            @if(request('q'))
                <a href="{{ route('superadmin.organizers.index') }}" class="btn" style="padding: 0.5rem 1rem; background: #F1F5F9; color: #475569;">Reset</a>
            @endif
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 1px solid var(--color-border);">
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Penyelenggara</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Status</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Event</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Peserta</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Terakhir Aktif</th>
                    <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($organizers as $org)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            @if($org->avatar_path)
                            <img src="{{ $org->getAvatarUrl() }}" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            @else
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #E2E8F0; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #64748B;">
                                {{ substr($org->name, 0, 1) }}
                            </div>
                            @endif
                            <div>
                                <div style="font-weight: 700; color: var(--color-text); font-size: 0.9rem;">{{ $org->name }}</div>
                                <div style="font-size: 0.75rem; color: #64748B; margin-top: 2px;">{{ $org->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        @if($org->is_active)
                        <span style="background: #F0FDF4; color: #16A34A; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; background: #16A34A; border-radius: 50%;"></span> Aktif
                        </span>
                        @else
                        <span style="background: #FEF2F2; color: #EF4444; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; background: #EF4444; border-radius: 50%;"></span> Nonaktif
                        </span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center; font-weight: 700; color: var(--color-text);">
                        {{ number_format($org->events_count) }}
                    </td>
                    <td style="padding: 1rem; text-align: center; font-weight: 700; color: var(--color-text);">
                        {{ number_format($org->participants_count) }}
                    </td>
                    <td style="padding: 1rem; font-size: 0.8rem; color: #64748B;">
                        @if($org->last_login_at)
                            {{ $org->last_login_at->diffForHumans() }}
                        @else
                            -
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <a href="{{ route('superadmin.organizers.show', $org) }}" class="btn" style="padding: 0.4rem 1rem; background: #EFF6FF; color: #3B82F6; font-size: 0.8rem; font-weight: 700; border-radius: 8px;">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 3rem; text-align: center; color: #94A3B8;">
                        <p style="margin: 0; font-weight: 600;">Belum ada Organizer yang terdaftar.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($organizers->hasPages())
    <div style="padding-top: 1.5rem; border-top: 1px solid #F1F5F9; margin-top: 1rem;">
        {{ $organizers->links() }}
    </div>
    @endif
</div>

@endsection
