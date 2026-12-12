@extends('layouts.app')
@section('title', 'Statistik Event')
@section('page-title', 'Statistik Event')
@section('content')

@if($events->isEmpty())
    <div style="text-align:center;padding:48px 24px;background:var(--color-surface);border-radius:18px;border:1px solid var(--color-border);">
        <div style="width:48px;height:48px;background:rgba(29,179,73,0.1);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:var(--color-primary);font-size:20px;">
            <i class="fas fa-chart-bar"></i>
        </div>
        <h3 style="font-size:16px;font-weight:700;color:var(--color-text-primary);margin-bottom:4px;">Belum Ada Data Statistik</h3>
        <p style="font-size:13px;color:var(--color-text-tertiary);margin:0;">Buat event terlebih dahulu untuk melihat statistik per event.</p>
    </div>
@else
    {{-- Apple-style Top Filter Bar --}}
    <div class="ap-toolbar">
        <form method="GET" action="{{ route('organizer.statistik.index') }}" class="ap-select-form">
            <div class="ap-select-wrap">
                <i class="fas fa-calendar-check ap-select-icon"></i>
                <select name="event_id" onchange="this.form.submit()" class="ap-select" aria-label="Pilih Event">
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ $selectedEvent && $selectedEvent->id === $ev->id ? 'selected' : '' }}>
                            {{ $ev->name }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down ap-select-chevron"></i>
            </div>
        </form>
        @if($selectedEvent)
            <a href="{{ route('organizer.events.show', $selectedEvent) }}" class="ap-event-link" title="Buka Detail Event">
                <span>Detail</span>
                <i class="fas fa-arrow-up-right-from-square"></i>
            </a>
        @endif
    </div>

    {{-- Apple-style 2x2 / 4-col Compact KPI Strip --}}
    <div class="ap-kpi-grid">
        <div class="ap-kpi-card">
            <div class="ap-kpi-label">Peserta</div>
            <div class="ap-kpi-val">{{ number_format($summary['participants']) }}</div>
        </div>
        <div class="ap-kpi-card">
            <div class="ap-kpi-label">Sesi Selesai</div>
            <div class="ap-kpi-val">{{ number_format($summary['completed_sessions']) }}</div>
        </div>
        <div class="ap-kpi-card">
            <div class="ap-kpi-label">Rata-rata Skor</div>
            <div class="ap-kpi-val is-primary">{{ number_format($summary['avg_score'], 1) }}</div>
        </div>
        <div class="ap-kpi-card">
            <div class="ap-kpi-label">Total Babak</div>
            <div class="ap-kpi-val">{{ number_format($summary['rounds_count']) }}</div>
        </div>
    </div>

    {{-- Chart Card --}}
    <div class="ap-card">
        <div class="ap-card-head">
            <h3>Performa Per Babak</h3>
            <span class="ap-pill-note">Sesi &amp; Rata-rata Skor</span>
        </div>
        @if($roundStats->isEmpty())
            <div style="padding:32px 16px;text-align:center;color:var(--color-text-tertiary);font-size:13px;">
                Belum ada babak pada event ini.
            </div>
        @else
            <div class="ap-chart-wrap">
                <canvas id="roundChart"></canvas>
            </div>
        @endif
    </div>

    {{-- Round Breakdown List (Apple Inset List Style) --}}
    <div class="ap-card">
        <div class="ap-card-head">
            <h3>Rincian Babak</h3>
            <span class="ap-pill-note">{{ $roundStats->count() }} Babak</span>
        </div>

        @if($roundStats->isEmpty())
            <div style="padding:24px 16px;text-align:center;color:var(--color-text-tertiary);font-size:13px;">
                Belum ada babak tersedia.
            </div>
        @else
            <div class="ap-list">
                @foreach($roundStats as $r)
                    <div class="ap-list-row">
                        <div class="ap-list-left">
                            <div class="ap-list-title">{{ $r->name }}</div>
                            <div class="ap-list-sub">
                                {{ $r->completed_sessions }}/{{ $r->total_sessions }} selesai
                                &middot; Maks {{ number_format($r->max_score, 1) }}
                            </div>
                        </div>
                        <div class="ap-list-right">
                            <div class="ap-score-badge">{{ number_format($r->avg_score, 1) }}</div>
                            <div class="ap-score-cap">Rata-rata</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif

<style>
    .ap-toolbar {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    .ap-select-form {
        flex: 1;
        min-width: 0;
    }
    .ap-select-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ap-select-icon {
        position: absolute;
        left: 12px;
        color: var(--color-primary);
        font-size: 13px;
        pointer-events: none;
    }
    .ap-select-chevron {
        position: absolute;
        right: 12px;
        color: var(--color-text-tertiary);
        font-size: 11px;
        pointer-events: none;
    }
    .ap-select {
        width: 100%;
        height: 40px;
        padding: 0 32px 0 34px;
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: var(--color-surface);
        font-size: 13.5px;
        font-weight: 700;
        color: var(--color-text-primary);
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
        outline: none;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        text-overflow: ellipsis;
    }
    .ap-select:focus {
        border-color: var(--color-primary);
    }
    .ap-event-link {
        height: 40px;
        padding: 0 14px;
        border-radius: 12px;
        background: var(--color-surface);
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: var(--color-primary);
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        flex-shrink: 0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .ap-event-link:hover {
        background: rgba(29, 179, 73, 0.06);
    }

    .ap-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 14px;
    }
    .ap-kpi-card {
        background: var(--color-surface);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 14px;
        padding: 14px 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .ap-kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--color-text-tertiary);
        margin-bottom: 4px;
    }
    .ap-kpi-val {
        font-size: 24px;
        font-weight: 800;
        color: var(--color-text-primary);
        letter-spacing: -0.5px;
        line-height: 1.1;
    }
    .ap-kpi-val.is-primary {
        color: var(--color-primary);
    }

    .ap-card {
        background: var(--color-surface);
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .ap-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }
    .ap-card-head h3 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: var(--color-text-primary);
        letter-spacing: -0.2px;
    }
    .ap-pill-note {
        font-size: 11px;
        font-weight: 600;
        color: var(--color-text-tertiary);
        background: var(--color-surface-soft);
        padding: 3px 9px;
        border-radius: 100px;
    }
    .ap-chart-wrap {
        height: 240px;
        position: relative;
    }

    .ap-list {
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 12px;
        overflow: hidden;
        background: var(--color-surface-soft);
    }
    .ap-list-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        background: #fff;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }
    .ap-list-row:last-child {
        border-bottom: none;
    }
    .ap-list-left {
        min-width: 0;
        flex: 1;
    }
    .ap-list-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--color-text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ap-list-sub {
        font-size: 11.5px;
        color: var(--color-text-tertiary);
        margin-top: 2px;
    }
    .ap-list-right {
        text-align: right;
        flex-shrink: 0;
    }
    .ap-score-badge {
        font-size: 15px;
        font-weight: 800;
        color: var(--color-primary);
        line-height: 1.1;
    }
    .ap-score-cap {
        font-size: 10px;
        font-weight: 600;
        color: var(--color-text-tertiary);
    }

    @media (max-width: 768px) {
        .ap-kpi-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .ap-kpi-card {
            padding: 12px 14px;
            border-radius: 12px;
        }
        .ap-kpi-val {
            font-size: 20px;
        }
        .ap-card {
            padding: 14px;
            border-radius: 14px;
        }
        .ap-chart-wrap {
            height: 200px;
        }
        .ap-list-row {
            padding: 10px 12px;
        }
    }
</style>

@endsection

@push('scripts')
@if($events->isNotEmpty() && $roundStats->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rawData = {!! json_encode($chartData) !!};
    const labels = rawData.map(d => d.name);
    const avgScores = rawData.map(d => d.avg);
    const sessions = rawData.map(d => d.sessions);

    const ctx = document.getElementById('roundChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0, 'rgba(29, 179, 73, 0.25)');
    gradient.addColorStop(1, 'rgba(29, 179, 73, 0.0)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Rata-rata Skor',
                    data: avgScores,
                    backgroundColor: 'rgba(29, 179, 73, 0.85)',
                    borderRadius: 8,
                    maxBarThickness: 36,
                },
                {
                    label: 'Sesi Selesai',
                    data: sessions,
                    backgroundColor: 'rgba(15, 23, 42, 0.12)',
                    borderRadius: 8,
                    maxBarThickness: 36,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        boxHeight: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 11, family: "'Montserrat', sans-serif", weight: '600' },
                        color: '#64748b'
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 10,
                    cornerRadius: 10,
                    titleFont: { size: 12, family: "'Montserrat', sans-serif" },
                    bodyFont: { size: 12, weight: '700', family: "'Montserrat', sans-serif" },
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
                    ticks: { font: { size: 11, family: "'Montserrat', sans-serif" }, color: '#94a3b8' }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { size: 11, family: "'Montserrat', sans-serif" }, color: '#64748b' }
                }
            }
        }
    });
});
</script>
@endif
@endpush
