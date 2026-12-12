@extends('layouts.app')

@section('title', $event->name)
@section('page-title', $event->name)

@section('content')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
@endpush

{{-- Breadcrumb --}}
<nav style="font-size:13px;color:var(--color-text-tertiary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
    <a href="{{ route('organizer.events.index') }}" style="color:var(--color-primary);text-decoration:none;font-weight:600;">Events</a>
    <i class="fas fa-chevron-right" style="font-size:9px;opacity:.5;"></i>
    <span style="font-weight:600;color:var(--color-text-secondary);">{{ Str::limit($event->name, 40) }}</span>
</nav>

{{-- Hero Banner --}}
<style>
  .show-hero { border-radius:20px;overflow:hidden;margin-bottom:20px;position:relative;min-height:160px;background:linear-gradient(135deg,var(--grad-start) 0%,var(--grad-end) 60%,#16a34a 100%); }
  .show-hero-inner { position:relative;z-index:2;padding:20px 20px 16px; }
  .show-hero h1 { font-size:20px;font-weight:900;color:#fff;letter-spacing:-.5px;margin-bottom:6px;line-height:1.3; }
  .show-actions { display:flex;flex-wrap:wrap;gap:8px;margin-top:14px; }
  .show-actions .btn-sm { font-size:12px;padding:7px 12px;border-radius:10px;white-space:nowrap; }
  @media(max-width:768px) {
    .show-actions { flex-wrap:nowrap;overflow-x:auto;gap:6px;-webkit-overflow-scrolling:touch;scrollbar-width:none; }
    .show-actions::-webkit-scrollbar { display:none; }
    .show-actions .btn-sm { font-size:11px;padding:6px 10px;flex-shrink:0; }
  }
  @media(min-width:769px) {
    .show-hero { min-height:220px; }
    .show-hero-inner { padding:36px 40px; }
    .show-hero h1 { font-size:30px; }
  }
</style>
<div class="show-hero">
    @if($event->poster_image)
    <img src="{{ Storage::url($event->poster_image) }}" alt="Poster"
         style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.25;">
    @endif
    <div class="show-hero-inner">
        <div style="margin-bottom:8px;">
            @php $badges=['draft'=>'rgba(255,255,255,.2)','published'=>'rgba(99,179,255,.3)','ongoing'=>'rgba(52,211,153,.3)','completed'=>'rgba(255,255,255,.15)','cancelled'=>'rgba(248,113,113,.3)']; @endphp
            <a href="{{ route('organizer.events.index') }}" style="color:rgba(255,255,255,.7);font-size:12px;text-decoration:none;"><i class="fas fa-arrow-left" style="margin-right:4px;"></i> Events</a>
        </div>
        <div style="margin-bottom:8px;">
            <span style="background:{{ $badges[$event->status] ?? 'rgba(255,255,255,.2)' }};color:#fff;border:1px solid rgba(255,255,255,.3);padding:3px 12px;border-radius:100px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">
                {{ $event->status }}
            </span>
        </div>
        <h1>{{ $event->name }}</h1>
        <p style="color:rgba(255,255,255,.75);font-size:12px;font-weight:500;">
            <i class="fas fa-calendar-alt" style="margin-right:4px;"></i>
            {{ $event->start_date->format('d M Y') }} — {{ $event->end_date->format('d M Y') }}
            @if($event->category)
            &nbsp;&bull;&nbsp;<i class="fas fa-tag" style="margin-right:3px;"></i>{{ $event->category }}
            @endif
        </p>
        <div class="show-actions">
            <a href="{{ route('organizer.events.edit', $event) }}" id="tour-event-edit" class="btn btn-sm" style="background:#fff;color:var(--grad-start);font-weight:700;">
                <i class="fas fa-pencil"></i> Edit
            </a>
            <a href="{{ route('organizer.participants.index', $event) }}" id="tour-event-peserta" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(8px);">
                <i class="fas fa-users"></i> Peserta
            </a>
            @if($event->isPointSystem())
            <a href="{{ route('organizer.events.leaderboard', $event) }}" id="tour-event-leaderboard" class="btn btn-sm" style="background:var(--color-warning);color:#fff;font-weight:700;">
                <i class="fas fa-trophy"></i> Leaderboard
            </a>
            @endif
            <a href="{{ route('organizer.questions.index', $event) }}" id="tour-event-soal" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(8px);">
                <i class="fas fa-list-ul"></i> Soal
            </a>
            @if($event->isQualificationSystem())
            <a href="{{ route('organizer.events.bracket', $event) }}" id="tour-event-bagan" class="btn btn-sm" style="background:linear-gradient(135deg,#1d4ed8,#2563eb);color:#fff;font-weight:700;">
                <i class="fas fa-sitemap"></i> Bagan
            </a>
            @endif
        </div>
    </div>
</div>

{{-- Stats Row --}}
<style>
  .show-stats { display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:20px; }
  @media(min-width:769px) { .show-stats { grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px; } }
  .show-stat-card { padding:14px 16px;border-radius:14px;display:flex;align-items:center;gap:12px; }
  .show-stat-icon { width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
  .show-stat-num { font-size:22px;font-weight:900;color:var(--color-text-primary);line-height:1; }
  .show-stat-label { font-size:11px;color:var(--color-text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-top:2px; }
</style>
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:18px;">
    <div class="card" style="padding:12px 14px;border-radius:14px;display:flex;align-items:center;gap:10px;">
        <div style="width:34px;height:34px;min-width:34px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-users" style="color:#166534;font-size:14px;"></i>
        </div>
        <div>
            <div style="font-size:20px;font-weight:900;color:var(--color-text-primary);line-height:1;">{{ $event->participants->count() }}</div>
            <div style="font-size:10px;color:var(--color-text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-top:2px;">Peserta</div>
        </div>
    </div>
    <div class="card" style="padding:12px 14px;border-radius:14px;display:flex;align-items:center;gap:10px;">
        <div style="width:34px;height:34px;min-width:34px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-layer-group" style="color:#16a34a;font-size:14px;"></i>
        </div>
        <div>
            <div style="font-size:20px;font-weight:900;color:var(--color-text-primary);line-height:1;">{{ $event->rounds->count() }}</div>
            <div style="font-size:10px;color:var(--color-text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-top:2px;">Babak</div>
        </div>
    </div>
    <div class="card" style="padding:12px 14px;border-radius:14px;display:flex;align-items:center;gap:10px;">
        <div style="width:34px;height:34px;min-width:34px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-book" style="color:#15803d;font-size:14px;"></i>
        </div>
        <div>
            <div style="font-size:20px;font-weight:900;color:var(--color-text-primary);line-height:1;">{{ $event->questionBanks->count() }}</div>
            <div style="font-size:10px;color:var(--color-text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-top:2px;">Bank Soal</div>
        </div>
    </div>
    <div class="card" style="padding:12px 14px;border-radius:14px;display:flex;align-items:center;gap:10px;">
        <div style="width:34px;height:34px;min-width:34px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-question-circle" style="color:#14532d;font-size:14px;"></i>
        </div>
        <div>
            <div style="font-size:20px;font-weight:900;color:var(--color-text-primary);line-height:1;">{{ $event->questionBanks->sum(fn($b) => $b->questions->count()) }}</div>
            <div style="font-size:10px;color:var(--color-text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-top:2px;">Total Soal</div>
        </div>
    </div>
</div>

{{-- Description (if any) --}}
@if($event->description)
<div class="card" style="margin-bottom:28px;border-radius:16px;padding:24px 28px;background:linear-gradient(135deg, #fff, #f8fafc);box-shadow:0 8px 16px rgba(0,0,0,.02);border:1px solid rgba(0,0,0,.04);">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <i class="fas fa-align-left" style="color:var(--color-primary);font-size:14px;"></i>
        <span style="font-size:12px;font-weight:800;color:var(--text-dark);letter-spacing:1px;text-transform:uppercase;">Deskripsi Event</span>
    </div>
    <p style="font-size:14px;color:var(--color-text-secondary);line-height:1.8;">{{ $event->description }}</p>
</div>
@endif

{{-- Rounds - Mobile Card List --}}
<div class="card" style="border-radius:16px;overflow:hidden;margin-bottom:20px;">
    <div class="card-header" style="padding:14px 16px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:30px;height:30px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-layer-group" style="color:#166534;font-size:13px;"></i>
            </div>
            <h3 class="card-title" style="font-size:15px;">Babak Ujian</h3>
        </div>
        <button id="tour-event-tambah-babak" class="btn btn-primary btn-sm" onclick="document.getElementById('modal-round').style.display='flex'" style="font-size:12px;padding:7px 14px;">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    @if($event->rounds->isEmpty())
        <div style="padding:40px;text-align:center;color:var(--color-text-tertiary);">
            <i class="fas fa-layer-group" style="font-size:32px;opacity:.3;display:block;margin-bottom:12px;"></i>
            <p style="font-weight:600;font-size:14px;margin-bottom:4px;">Belum ada Babak</p>
            <p style="font-size:12px;opacity:.6;">Klik "+ Tambah" untuk membuat babak ujian pertama.</p>
        </div>
    @else
        <div style="display:flex;flex-direction:column;gap:0;">
            @foreach($event->rounds as $round)
            @php
                $bankCount = $round->questionBanks->first()?->questions->count() ?? 0;
                $bankName = $round->questionBanks->first()?->name ?? '—';
                $statusColors = ['ongoing' => '#16a34a', 'completed' => '#6b7280', 'upcoming' => '#2563eb'];
                $statusBg = ['ongoing' => '#dcfce7', 'completed' => '#f3f4f6', 'upcoming' => '#dbeafe'];
            @endphp
            <div style="padding:12px 16px;border-bottom:1px solid var(--color-border);">
                {{-- Row 1: Nomor + Nama + Status --}}
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="width:24px;height:24px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:7px;font-size:11px;font-weight:900;color:#166534;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $round->sequence }}</span>
                        <span style="font-weight:800;font-size:14px;color:var(--color-text-primary);">{{ $round->name }}</span>
                    </div>
                    <span style="background:{{ $statusBg[$round->status] ?? '#f3f4f6' }};color:{{ $statusColors[$round->status] ?? '#374151' }};padding:3px 10px;border-radius:100px;font-size:11px;font-weight:700;">
                        @if($round->status == 'ongoing') Berlangsung
                        @elseif($round->status == 'completed') Selesai
                        @else Belum Mulai @endif
                    </span>
                </div>
                {{-- Row 2: Detail info --}}
                <div style="display:flex;flex-wrap:wrap;gap:10px;font-size:11px;color:var(--color-text-tertiary);margin-bottom:10px;">
                    <span><i class="fas fa-calendar" style="margin-right:3px;"></i>{{ $round->start_time->format('d M Y H:i') }}</span>
                    <span><i class="fas fa-clock" style="margin-right:3px;"></i>{{ $round->duration_minutes }} mnt</span>
                    <span><i class="fas fa-list" style="margin-right:3px;"></i>{{ $round->max_questions }} soal</span>
                    @if($bankName !== '—')<span><i class="fas fa-book" style="margin-right:3px;color:var(--color-primary);"></i>{{ $bankName }}</span>@endif
                </div>
                {{-- Row 3: Actions --}}
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <a href="{{ route('organizer.rounds.participants', $round) }}" class="btn btn-secondary btn-sm" style="font-size:11px;padding:5px 10px;"><i class="fas fa-users"></i> Peserta</a>
                    <a href="{{ route('organizer.reports.ranking', $round) }}" class="btn btn-secondary btn-sm" style="font-size:11px;padding:5px 10px;"><i class="fas fa-trophy"></i> Ranking</a>
                    <a href="{{ route('organizer.grading.index', $round) }}" class="btn btn-secondary btn-sm" style="font-size:11px;padding:5px 10px;"><i class="fas fa-pen-ruler"></i> Nilai</a>
                    <a href="javascript:void(0)" onclick="document.getElementById('modal-round-edit-{{ $round->id }}').style.display='flex'" class="btn btn-secondary btn-sm" style="font-size:11px;padding:5px 10px;"><i class="fas fa-pencil"></i></a>
                    <form method="POST" action="{{ route('organizer.rounds.destroy', $round) }}" style="display:inline;" data-confirm="Hapus babak {{ $round->name }}?">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" style="font-size:11px;padding:5px 10px;"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>

            {{-- Modal Edit Babak --}}
                            <div id="modal-round-edit-{{ $round->id }}" style="display:none;position:fixed;inset:0;z-index:300;background:rgba(5,46,22,.7);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:24px;text-align:left;">
                                <div style="background:var(--color-surface);border-radius:24px;width:640px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 32px 64px rgba(0,0,0,.25);border:1px solid var(--color-border);">
                                    {{-- Modal Header --}}
                                    <div style="padding:24px 32px;border-bottom:1px solid var(--color-border);display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;background:var(--color-surface);z-index:10;border-radius:24px 24px 0 0;">
                                        <div style="display:flex;align-items:flex-start;gap:16px;">
                                            <div style="width:40px;height:40px;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:12px;display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-pencil" style="color:#fff;font-size:16px;"></i>
                                            </div>
                                            <div>
                                                <h3 style="font-size:17px;font-weight:800;color:var(--color-text-primary);margin:0;">Edit Babak Ujian</h3>
                                                <p style="font-size:12px;color:var(--color-text-tertiary);margin:0;">{{ $round->name }}</p>
                                            </div>
                                        </div>
                                        <button onclick="document.getElementById('modal-round-edit-{{ $round->id }}').style.display='none'"
                                                style="width:32px;height:32px;border-radius:50%;background:var(--color-surface-hover);border:none;cursor:pointer;font-size:18px;color:var(--color-text-tertiary);display:flex;align-items:center;justify-content:center;transition:.2s;"
                                                onmouseover="this.style.background='var(--color-danger)';this.style.color='#fff'"
                                                onmouseout="this.style.background='var(--color-surface-hover)';this.style.color='var(--color-text-tertiary)'">&times;</button>
                                    </div>

                                    {{-- Form --}}
                                    <form method="POST" action="{{ route('organizer.rounds.update', $round) }}" style="padding:24px 32px;">
                                        @csrf @method('PUT')
                                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                            <div style="grid-column:1/-1;">
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Nama Babak <span style="color:var(--color-danger)">*</span></label>
                                                <input type="text" name="name" class="form-input" value="{{ $round->name }}" required style="font-size:15px;font-weight:600;">
                                            </div>

                                            @if($event->isQualificationSystem())
                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Tipe Babak</label>
                                                <select name="round_type" class="form-input">
                                                    <option value="">— Pilih Tipe —</option>
                                                    <option value="qualification" {{ $round->round_type == 'qualification' ? 'selected' : '' }}>Kualifikasi Massal</option>
                                                    <option value="group_stage" {{ $round->round_type == 'group_stage' ? 'selected' : '' }}>Penyisihan / Grup</option>
                                                    <option value="round_of_64" {{ $round->round_type == 'round_of_64' ? 'selected' : '' }}>64 Besar</option>
                                                    <option value="round_of_32" {{ $round->round_type == 'round_of_32' ? 'selected' : '' }}>32 Besar</option>
                                                    <option value="quarter_final" {{ $round->round_type == 'quarter_final' ? 'selected' : '' }}>Perempat Final (8 Besar)</option>
                                                    <option value="semi_final" {{ $round->round_type == 'semi_final' ? 'selected' : '' }}>Semifinal (4 Besar)</option>
                                                    <option value="final" {{ $round->round_type == 'final' ? 'selected' : '' }}>Grand Final</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Lolos ke Berikutnya (Top-N)</label>
                                                <input type="number" name="advancement_limit" class="form-input" value="{{ $round->advancement_limit }}" min="1">
                                            </div>
                                            @endif

                                            <div style="grid-column:1/-1;">
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Bank Soal</label>
                                                <select name="bank_id" class="form-input">
                                                    <option value="">— Pilih Bank Soal (opsional) —</option>
                                                    @foreach($event->questionBanks as $bank)
                                                        <option value="{{ $bank->id }}" {{ ($round->questionBanks->first()?->id == $bank->id) ? 'selected' : '' }}>
                                                            {{ $bank->name }} ({{ $bank->questions->count() }} soal)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Waktu Mulai <span style="color:var(--color-danger)">*</span></label>
                                                <input type="datetime-local" name="start_time" class="form-input" value="{{ $round->start_time->format('Y-m-d\TH:i') }}" required>
                                            </div>
                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Waktu Selesai <span style="color:var(--color-danger)">*</span></label>
                                                <input type="datetime-local" name="end_time" class="form-input" value="{{ $round->end_time->format('Y-m-d\TH:i') }}" required>
                                            </div>

                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Durasi (menit) <span style="color:var(--color-danger)">*</span></label>
                                                <input type="number" name="duration_minutes" class="form-input" value="{{ $round->duration_minutes }}" min="5" max="480" required>
                                            </div>
                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Maks. Soal <span style="color:var(--color-danger)">*</span></label>
                                                <input type="number" name="max_questions" class="form-input" value="{{ $round->max_questions }}" min="1" max="200" required>
                                            </div>

                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Warning Pelanggaran</label>
                                                <input type="number" name="warning_threshold" class="form-input" value="{{ $round->warning_threshold }}" min="1">
                                            </div>
                                            <div>
                                                <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Auto-Submit (ke-)</label>
                                                <input type="number" name="auto_submit_threshold" class="form-input" value="{{ $round->auto_submit_threshold }}" min="2">
                                            </div>

                                            <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                                                <input type="checkbox" name="randomize_questions" id="rq-{{ $round->id }}" value="1" {{ $round->randomize_questions ? 'checked' : '' }} style="width:18px;height:18px;">
                                                <label for="rq-{{ $round->id }}" style="font-size:14px;font-weight:600;">Acak Urutan Soal</label>
                                            </div>
                                            <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                                                <input type="checkbox" name="randomize_options" id="ro-{{ $round->id }}" value="1" {{ $round->randomize_options ? 'checked' : '' }} style="width:18px;height:18px;">
                                                <label for="ro-{{ $round->id }}" style="font-size:14px;font-weight:600;">Acak Pilihan</label>
                                            </div>
                                        </div>
                                        <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:28px;padding-top:20px;border-top:1px solid var(--color-border);">
                                            <button type="button" onclick="document.getElementById('modal-round-edit-{{ $round->id }}').style.display='none'" class="btn btn-secondary" style="padding:12px 24px;">Batal</button>
                                            <button type="submit" class="btn btn-primary" style="padding:12px 28px;font-size:15px;font-weight:700;">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

            @endforeach
        </div>
    @endif
</div>

{{-- Modal Tambah Babak --}}
<div id="modal-round" style="{{ $errors->any() ? 'display:flex' : 'display:none' }};position:fixed;inset:0;z-index:300;background:rgba(5,46,22,.7);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:24px;">
    <div style="background:var(--color-surface);border-radius:24px;width:640px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 32px 64px rgba(0,0,0,.25);border:1px solid var(--color-border);">

        {{-- Modal Header --}}
        <div style="padding:24px 32px;border-bottom:1px solid var(--color-border);display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;background:var(--color-surface);z-index:10;border-radius:24px 24px 0 0;">
            <div style="display:flex;align-items:flex-start;gap:16px;">
                <div style="width:40px;height:40px;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-layer-group" style="color:#fff;font-size:16px;"></i>
                </div>
                <div>
                    <h3 style="font-size:17px;font-weight:800;color:var(--color-text-primary);margin:0;">Tambah Babak Ujian</h3>
                    <p style="font-size:12px;color:var(--color-text-tertiary);margin:0;">{{ $event->name }}</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-round').style.display='none'"
                    style="width:32px;height:32px;border-radius:50%;background:var(--color-surface-hover);border:none;cursor:pointer;font-size:18px;color:var(--color-text-tertiary);display:flex;align-items:center;justify-content:center;transition:.2s;"
                    onmouseover="this.style.background='var(--color-danger)';this.style.color='#fff'"
                    onmouseout="this.style.background='var(--color-surface-hover)';this.style.color='var(--color-text-tertiary)'">&times;</button>
        </div>

        {{-- Errors --}}
        @if($errors->any())
        <div style="padding:16px 32px 0;">
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:14px 16px;display:flex;gap:12px;align-items:flex-start;">
                <i class="fas fa-exclamation-circle" style="color:#dc2626;margin-top:2px;flex-shrink:0;"></i>
                <ul style="margin:0;padding-left:16px;color:#b91c1c;font-size:13px;line-height:1.8;">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('organizer.rounds.store', $event) }}" style="padding:24px 32px;">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                <div style="grid-column:1/-1;">
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Nama Babak <span style="color:var(--color-danger)">*</span></label>
                    <input type="text" name="name" class="form-input" value="{{ old('name') }}"
                           placeholder="contoh: Penyisihan, Semifinal, Final" required
                           style="font-size:15px;font-weight:600;">
                </div>

                @if($event->isQualificationSystem())
                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Tipe Babak</label>
                    <select name="round_type" class="form-input">
                        <option value="">— Pilih Tipe —</option>
                        <option value="qualification">Kualifikasi Massal</option>
                        <option value="group_stage">Penyisihan / Grup</option>
                        <option value="round_of_64">64 Besar</option>
                        <option value="round_of_32">32 Besar</option>
                        <option value="quarter_final">Perempat Final (8 Besar)</option>
                        <option value="semi_final">Semifinal (4 Besar)</option>
                        <option value="final">Grand Final</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Lolos ke Berikutnya (Top-N)</label>
                    <input type="number" name="advancement_limit" class="form-input" value="{{ old('advancement_limit') }}" min="1" placeholder="Kosongkan jika final">
                </div>
                @endif

                <div style="grid-column:1/-1;">
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Bank Soal</label>
                    <select name="bank_id" class="form-input">
                        <option value="">— Pilih Bank Soal (opsional) —</option>
                        @foreach($event->questionBanks as $bank)
                            <option value="{{ $bank->id }}" {{ old('bank_id') == $bank->id ? 'selected' : '' }}>
                                {{ $bank->name }} ({{ $bank->questions->count() }} soal)
                            </option>
                        @endforeach
                    </select>
                    @if($event->questionBanks->isEmpty())
                    <p style="margin-top:6px;font-size:12px;color:#d97706;">
                        <i class="fas fa-info-circle"></i> Belum ada Bank Soal.
                        <a href="{{ route('organizer.questions.index', $event) }}" style="color:var(--color-primary);font-weight:600;">Buat sekarang →</a>
                    </p>
                    @endif
                </div>

                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Waktu Mulai <span style="color:var(--color-danger)">*</span></label>
                    <input type="datetime-local" name="start_time" class="form-input" value="{{ old('start_time') }}" required>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Waktu Selesai <span style="color:var(--color-danger)">*</span></label>
                    <input type="datetime-local" name="end_time" class="form-input" value="{{ old('end_time') }}" required>
                    @error('end_time')<p style="font-size:12px;color:var(--color-danger);margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Durasi (menit) <span style="color:var(--color-danger)">*</span></label>
                    <input type="number" name="duration_minutes" class="form-input" value="{{ old('duration_minutes', 60) }}" min="5" max="480" required>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Maks. Soal <span style="color:var(--color-danger)">*</span></label>
                    <input type="number" name="max_questions" class="form-input" value="{{ old('max_questions', 30) }}" min="1" max="200" required>
                </div>

                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Warning Pelanggaran (ke-)</label>
                    <input type="number" name="warning_threshold" class="form-input" value="{{ old('warning_threshold', 3) }}" min="1">
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">Auto-Submit (ke-)</label>
                    <input type="number" name="auto_submit_threshold" class="form-input" value="{{ old('auto_submit_threshold', 5) }}" min="2">
                </div>

                <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="randomize_questions" id="rq" value="1" {{ old('randomize_questions','1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--color-primary);">
                    <label for="rq" style="font-size:14px;font-weight:600;cursor:pointer;">Acak Urutan Soal</label>
                </div>
                <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="randomize_options" id="ro" value="1" {{ old('randomize_options','1') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--color-primary);">
                    <label for="ro" style="font-size:14px;font-weight:600;cursor:pointer;">Acak Pilihan Jawaban</label>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:28px;padding-top:20px;border-top:1px solid var(--color-border);">
                <button type="button" onclick="document.getElementById('modal-round').style.display='none'" class="btn btn-secondary" style="padding:12px 24px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding:12px 28px;font-size:15px;font-weight:700;">
                    <i class="fas fa-save"></i> Simpan Babak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modal-round').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

// Event Detail Guided Tour
document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.driver !== 'undefined') {
        const hasCompletedEventTour = localStorage.getItem('event_detail_tour_completed');
        
        if (!hasCompletedEventTour) {
            const driver = window.driver.js.driver;
            const tour = driver({
                showProgress: true,
                doneBtnText: 'Selesai',
                nextBtnText: 'Lanjut &rarr;',
                prevBtnText: '&larr; Kembali',
                progressText: 'Langkah @{{current}} dari @{{total}}',
                allowClose: true,
                overlayColor: 'rgba(0, 0, 0, 0.7)',
                onDestroyStarted: () => {
                    if (!tour.hasNextStep()) {
                        tour.destroy();
                        localStorage.setItem('event_detail_tour_completed', 'true');
                    } else {
                        Swal.fire({
                            title: 'Berhenti dari Tour?',
                            text: 'Anda yakin ingin menghentikan panduan interaktif ini?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#1db349',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Hentikan',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                tour.destroy();
                                localStorage.setItem('event_detail_tour_completed', 'true');
                            }
                        });
                    }
                },
                steps: [
                    { element: '#tour-event-peserta', popover: { title: 'Daftar Peserta', description: 'Tambahkan atau import data peserta yang berhak mengikuti event ini melalui menu ini.', side: "bottom", align: 'start' } },
                    { element: '#tour-event-soal', popover: { title: 'Kelola Soal Ujian', description: 'Buat paket soal baru atau import bank soal yang sudah ada untuk digunakan pada ujian.', side: "bottom", align: 'start' } },
                    { element: '#tour-event-tambah-babak', popover: { title: 'Tambah Babak Ujian', description: 'Event ini butuh babak penyisihan atau final? Tambahkan babaknya di sini beserta jadwal dan durasinya.', side: "left", align: 'start' } }
                ]
            });

            // Start Tour
            setTimeout(() => { tour.drive(); }, 800);
        }
    }
});
</script>
@endsection
