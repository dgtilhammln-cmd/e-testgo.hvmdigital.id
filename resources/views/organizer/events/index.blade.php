@extends('layouts.app')

@section('title', 'Daftar Event')
@section('page-title', 'Daftar Event')

@section('content')
    {{-- Single-Row Compact Toolbar: Search + Status + (+) Button --}}
    <div class="evt-toolbar">
        <div class="evt-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari event..." {{ $events->isEmpty() ? 'disabled' : '' }}>
        </div>
        <select id="statusFilter" class="evt-status-select" {{ $events->isEmpty() ? 'disabled' : '' }}>
            <option value="all">Semua</option>
            <option value="published">Aktif</option>
            <option value="ongoing">Berlangsung</option>
            <option value="completed">Selesai</option>
            <option value="draft">Draft</option>
            <option value="cancelled">Dibatalkan</option>
        </select>
        <a href="{{ route('organizer.events.create') }}" id="tour-index-create-event" class="btn btn-primary evt-add-btn" title="Buat Event Baru" aria-label="Buat Event Baru">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    @if($events->isEmpty())
        <div style="text-align:center;padding:48px 24px;background:var(--color-surface);border-radius:16px;border:1.5px dashed var(--color-border);">
            <div style="width:52px;height:52px;background:rgba(29,179,73,0.1);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <i class="fas fa-calendar-plus" style="font-size:22px;color:var(--color-primary);"></i>
            </div>
            <h3 style="font-size:16px;font-weight:800;color:var(--color-text-primary);margin-bottom:6px;">Belum Ada Event</h3>
            <p style="color:var(--color-text-tertiary);font-size:12.5px;margin-bottom:18px;">Mulai dengan membuat event pertama Anda.</p>
            <a href="{{ route('organizer.events.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Buat Event
            </a>
        </div>
    @else
        {{-- Compact Minimalist Card Grid --}}
        <div class="evt-grid">
            @foreach($events as $event)
                @php
                    $statusLabel = ['draft' => 'Draft', 'published' => 'Aktif', 'ongoing' => 'Berlangsung', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                    $statusColor = ['draft' => '#475569', 'published' => '#1d4ed8', 'ongoing' => '#15803d', 'completed' => '#047857', 'cancelled' => '#b91c1c'];
                    $statusBg    = ['draft' => '#f1f5f9', 'published' => '#dbeafe', 'ongoing' => '#dcfce7', 'completed' => '#d1fae5', 'cancelled' => '#fee2e2'];
                @endphp

                <div id="{{ $loop->first ? 'tour-index-event-card' : 'event-card-' . $event->id }}" class="event-card evt-card"
                    data-name="{{ strtolower($event->name) }}" data-status="{{ $event->status }}"
                    onclick="window.location='{{ route('organizer.events.show', $event) }}'">

                    {{-- Card Main --}}
                    <div class="evt-card-body">
                        <div class="evt-thumb">
                            @if($event->poster_image)
                                <img src="{{ Storage::url($event->poster_image) }}" alt="{{ $event->name }}">
                            @else
                                <i class="fas fa-trophy"></i>
                            @endif
                        </div>

                        <div class="evt-info">
                            <div class="evt-top-meta">
                                <span class="evt-badge" style="background:{{ $statusBg[$event->status] ?? '#f1f5f9' }};color:{{ $statusColor[$event->status] ?? '#475569' }};">
                                    {{ $statusLabel[$event->status] ?? $event->status }}
                                </span>
                                <span class="evt-date">
                                    <i class="far fa-calendar-alt"></i> {{ $event->start_date->format('d M Y') }}
                                </span>
                            </div>
                            <h3 class="evt-title">{{ $event->name }}</h3>
                        </div>

                        {{-- 3-dot Menu --}}
                        <div class="evt-menu-wrap" onclick="event.stopPropagation()">
                            <button id="dd-{{ $event->id }}" onclick="toggleMenu({{ $event->id }})" class="evt-menu-btn" aria-label="Menu Event">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div id="menu-{{ $event->id }}" class="evt-dropdown">
                                <a href="{{ route('organizer.events.edit', $event) }}" class="evt-dropdown-item">
                                    <i class="fas fa-pencil" style="color:var(--color-primary);width:14px;"></i> Edit Event
                                </a>
                                <a href="{{ route('organizer.participants.index', $event) }}" class="evt-dropdown-item">
                                    <i class="fas fa-users" style="color:var(--color-primary);width:14px;"></i> Kelola Peserta
                                </a>
                                <div style="height:1px;background:var(--color-border);margin:4px 0;"></div>
                                <form id="delete-form-{{ $event->id }}" method="POST" action="{{ route('organizer.events.destroy', $event) }}" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                        onclick="confirmDeleteEvent({{ $event->id }}, '{{ addslashes($event->name) }}')"
                                        class="evt-dropdown-item evt-dropdown-danger">
                                        <i class="fas fa-trash" style="width:14px;"></i> Hapus Event
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="evt-card-foot">
                        <div class="evt-participants">
                            <i class="fas fa-users"></i>
                            <strong>{{ $event->participants_count }}</strong> Peserta
                        </div>
                        <a href="{{ route('organizer.events.show', $event) }}" onclick="event.stopPropagation()" class="evt-detail-link">
                            Kelola <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <style>
            .evt-toolbar {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 16px;
                flex-wrap: nowrap;
            }
            .evt-search-wrap {
                position: relative;
                flex: 1;
                min-width: 0;
            }
            .evt-search-wrap i {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--color-text-tertiary);
                font-size: 12.5px;
                pointer-events: none;
            }
            .evt-search-wrap input {
                width: 100%;
                height: 38px;
                padding: 0 12px 0 34px;
                border-radius: 10px;
                border: 1px solid var(--color-border);
                background: var(--color-surface);
                font-size: 12.5px;
                color: var(--color-text-primary);
                outline: none;
                transition: border-color .15s;
            }
            .evt-search-wrap input:focus { border-color: var(--color-primary); }
            .evt-status-select {
                height: 38px;
                padding: 0 10px;
                border-radius: 10px;
                border: 1px solid var(--color-border);
                background: var(--color-surface);
                font-size: 12.5px;
                font-weight: 600;
                color: var(--color-text-primary);
                outline: none;
                cursor: pointer;
                flex-shrink: 0;
                max-width: 130px;
            }
            .evt-add-btn {
                width: 38px;
                height: 38px;
                padding: 0 !important;
                border-radius: 10px !important;
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                font-size: 14px;
            }

            .evt-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
                gap: 12px;
            }
            .evt-card {
                background: var(--color-surface);
                border: 1px solid var(--color-border);
                border-radius: 14px;
                box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
                transition: transform .18s, box-shadow .18s, border-color .18s;
                cursor: pointer;
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
            .evt-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
                border-color: rgba(29, 179, 73, .35);
            }
            .evt-card-body {
                padding: 13px 14px;
                display: flex;
                align-items: flex-start;
                gap: 11px;
            }
            .evt-thumb {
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
            .evt-thumb img { width: 100%; height: 100%; object-fit: cover; }
            .evt-info { flex: 1; min-width: 0; }
            .evt-top-meta {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 4px;
                flex-wrap: wrap;
            }
            .evt-badge {
                padding: 2px 8px;
                border-radius: 100px;
                font-size: 10px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .3px;
            }
            .evt-date {
                font-size: 11px;
                color: var(--color-text-tertiary);
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }
            .evt-title {
                margin: 0;
                font-size: 14px;
                font-weight: 800;
                color: var(--color-text-primary);
                line-height: 1.35;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .evt-menu-wrap { position: relative; flex-shrink: 0; }
            .evt-menu-btn {
                width: 28px;
                height: 28px;
                border-radius: 8px;
                background: transparent;
                border: 1px solid transparent;
                color: var(--color-text-tertiary);
                cursor: pointer;
                font-size: 13px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: .15s;
            }
            .evt-menu-btn:hover {
                background: var(--color-surface-soft);
                color: var(--color-text-primary);
                border-color: var(--color-border);
            }
            .evt-dropdown {
                display: none;
                position: absolute;
                right: 0;
                top: 32px;
                background: var(--color-surface);
                box-shadow: 0 10px 28px rgba(0,0,0,.14);
                border-radius: 12px;
                padding: 6px;
                min-width: 158px;
                z-index: 50;
                border: 1px solid var(--color-border);
            }
            .evt-dropdown-item {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 8px 10px;
                color: var(--color-text-primary);
                text-decoration: none;
                border-radius: 8px;
                font-size: 12.5px;
                font-weight: 600;
                background: none;
                border: none;
                cursor: pointer;
                text-align: left;
                transition: .12s;
            }
            .evt-dropdown-item:hover { background: var(--color-surface-hover); }
            .evt-dropdown-danger { color: var(--color-danger); }
            .evt-dropdown-danger:hover { background: #fef2f2; }

            .evt-card-foot {
                padding: 9px 14px;
                border-top: 1px solid var(--color-border);
                background: var(--color-surface-soft);
                border-radius: 0 0 14px 14px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .evt-participants {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 12px;
                font-weight: 600;
                color: var(--color-text-secondary);
            }
            .evt-participants i { color: var(--color-primary); font-size: 11px; }
            .evt-participants strong { font-weight: 800; color: var(--color-text-primary); }
            .evt-detail-link {
                font-size: 12px;
                font-weight: 800;
                color: var(--color-primary);
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            @media (max-width: 640px) {
                .evt-grid { grid-template-columns: 1fr; gap: 10px; }
                .evt-status-select { max-width: 106px; padding: 0 8px; font-size: 12px; }
                .evt-card-body { padding: 12px; gap: 10px; }
                .evt-thumb { width: 38px; height: 38px; font-size: 15px; }
                .evt-title { font-size: 13.5px; }
                .evt-card-foot { padding: 8px 12px; }
            }
        </style>

        {{-- Empty State for Filter --}}
        <div id="emptyFilterState"
            style="display:none;text-align:center;padding:60px 20px;background:var(--color-surface);border-radius:20px;border:2px dashed var(--color-border);margin-top:20px;">
            <i class="fas fa-search" style="font-size:32px;color:var(--color-text-tertiary);margin-bottom:12px;"></i>
            <h3 style="font-size:18px;font-weight:800;color:var(--color-text-primary);margin-bottom:8px;">Tidak ada event yang
                sesuai</h3>
            <p style="color:var(--color-text-tertiary);font-size:13px;">Coba gunakan kata kunci lain atau ubah filter status.
            </p>
        </div>

        <div style="margin-top:24px;" id="paginationContainer">{{ $events->links() }}</div>
    @endif

    <script>
        function toggleMenu(id) {
            const menu = document.getElementById('menu-' + id);
            document.querySelectorAll('[id^="menu-"]').forEach(m => {
                if (m.id !== 'menu-' + id) m.style.display = 'none';
            });
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('[id^="dd-"]') && !e.target.closest('[id^="menu-"]')) {
                document.querySelectorAll('[id^="menu-"]').forEach(m => m.style.display = 'none');
            }
        });

        function confirmDeleteEvent(eventId, eventName) {
            showConfirm('Hapus Event', `Yakin hapus event "${eventName}"? Semua data peserta, soal, dan sesi akan terhapus!`, 'danger').then(function(result) {
                if (result) {
                    document.getElementById('delete-form-' + eventId).submit();
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const eventCards = document.querySelectorAll('.event-card');
            const emptyState = document.getElementById('emptyFilterState');
            const paginationContainer = document.getElementById('paginationContainer');

            function filterEvents() {
                if (!searchInput || !statusFilter) return;
                const searchTerm = searchInput.value.toLowerCase();
                const statusTerm = statusFilter.value;
                let visibleCount = 0;

                eventCards.forEach(card => {
                    const name = card.getAttribute('data-name');
                    const status = card.getAttribute('data-status');

                    const matchesSearch = name.includes(searchTerm);
                    const matchesStatus = statusTerm === 'all' || status === statusTerm;

                    if (matchesSearch && matchesStatus) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }

                // Hide pagination when filtering to avoid confusion
                if (paginationContainer) {
                    paginationContainer.style.display = (searchTerm === '' && statusTerm === 'all') ? 'block' : 'none';
                }
            }

            if (searchInput) searchInput.addEventListener('input', filterEvents);
            if (statusFilter) statusFilter.addEventListener('change', filterEvents);
        });

        // Event Index Guided Tour
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.driver !== 'undefined') {
                const hasCompletedIndexTour = localStorage.getItem('event_index_tour_completed');

                if (!hasCompletedIndexTour) {
                    const driver = window.driver.js.driver;

                    let tourSteps = [
                        { element: '#tour-index-create-event', popover: { title: 'Buat Event Baru', description: 'Klik tombol ini untuk mulai membuat event pertama Anda. Semua pengaturan bisa diubah nanti.', side: "bottom", align: 'start' } }
                    ];

                    if (document.getElementById('tour-index-event-card')) {
                        tourSteps.push({ element: '#tour-index-event-card', popover: { title: 'Detail Event', description: 'Klik pada kartu event ini untuk masuk ke dalam Halaman Detail Event. Di sana Anda bisa menambahkan soal dan peserta.', side: "top", align: 'start' } });
                    }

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
                                localStorage.setItem('event_index_tour_completed', 'true');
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
                                        localStorage.setItem('event_index_tour_completed', 'true');
                                    }
                                });
                            }
                        },
                        steps: tourSteps
                    });

                    // Start Tour
                    setTimeout(() => { tour.drive(); }, 600);
                }
            }
        });
    </script>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css" />
    @endpush
@endsection