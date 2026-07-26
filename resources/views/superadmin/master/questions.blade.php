@extends('layouts.app')
@section('title', 'Data Soal Global')
@section('content')

<div class="header-container" style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem;">Data Soal Global</h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Pantau seluruh data soal dari semua event dan penyelenggara.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h3 style="font-size: 1.1rem; font-weight: 700; margin: 0;">Semua Soal</h3>
        
        <form action="{{ route('superadmin.master.questions') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
            <select name="organizer_id" class="form-input" style="padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--color-border); font-size: 0.875rem; min-width: 180px;">
                <option value="">-- Semua Organizer --</option>
                @foreach($organizers as $org)
                    <option value="{{ $org->id }}" {{ request('organizer_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                @endforeach
            </select>
            
            <select name="event_id" class="form-input" style="padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--color-border); font-size: 0.875rem; min-width: 180px;">
                <option value="">-- Semua Event --</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->name }}</option>
                @endforeach
            </select>
            
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari teks soal..." class="form-input" style="padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--color-border); font-size: 0.875rem; max-width: 150px;">
            
            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Filter</button>
            
            @if(request('search') || request('organizer_id') || request('event_id'))
                <a href="{{ route('superadmin.master.questions') }}" class="btn" style="padding: 0.5rem 1rem; background: #F1F5F9; color: #475569;">Reset</a>
            @endif

            <button type="submit" name="export" value="excel" class="btn" style="padding: 0.5rem 1rem; background: #16A34A; color: white; border: none;">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 1px solid var(--color-border);">
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Potongan Soal</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Tipe</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Bank Soal</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Penyelenggara / Event</th>
                    <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Waktu Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $question)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 1rem; max-width: 300px;">
                        <div style="font-weight: 600; color: var(--color-text); font-size: 0.85rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ strip_tags($question->question_text) }}
                        </div>
                    </td>
                    <td style="padding: 1rem; font-size: 0.85rem; color: #475569;">
                        @if($question->type === 'multiple_choice')
                            <span style="background:#DBEAFE; color:#1D4ED8; padding: 2px 8px; border-radius: 4px; font-weight:700; font-size:0.75rem;">PG</span>
                        @else
                            <span style="background:#FCE7F3; color:#BE185D; padding: 2px 8px; border-radius: 4px; font-weight:700; font-size:0.75rem;">ESAI</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; font-size: 0.85rem; color: #475569;">
                        {{ $question->questionGroup->name ?? '-' }}
                    </td>
                    <td style="padding: 1rem; font-size: 0.85rem;">
                        <div style="color: var(--color-text); font-weight: 700;">{{ $question->questionGroup->event->organizer->name ?? '-' }}</div>
                        <div style="color: #64748B; font-size: 0.75rem;">{{ $question->questionGroup->event->name ?? '-' }}</div>
                    </td>
                    <td style="padding: 1rem; font-size: 0.85rem; color: #64748B;">
                        {{ $question->created_at ? $question->created_at->format('d M Y, H:i') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 2rem; text-align: center; color: #64748B;">Belum ada data soal.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($questions->hasPages())
    <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
        {{ $questions->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection
