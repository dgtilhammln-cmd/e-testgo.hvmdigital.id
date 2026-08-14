@extends('layouts.app')

@section('title', 'Daftar Event')
@section('page-title', 'Daftar Event')

@section('content')
    {{-- Page Header --}}
    <div class="mobile-stack"
        style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;gap:16px;">
        <div>
            <h1
                style="font-size:26px;font-weight:900;color:var(--color-text-primary);letter-spacing:-.5px;margin-bottom:4px;">
                Semua Event</h1>
            <p style="font-size:13px;color:var(--color-text-tertiary);">Kelola seluruh kompetisi, ujian dan olimpiade Anda
            </p>
        </div>
        <a href="{{ route('organizer.events.create') }}" id="tour-index-create-event" class="btn btn-primary"
            style="padding:10px 16px;font-size:13px;font-weight:700;border-radius:12px;white-space:nowrap;">
            <i class="fas fa-plus"></i> Buat Event Baru
        </a>
    </div>

    @if(!$events->isEmpty())
        <div style="margin-bottom:24px;display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
            <div style="position:relative;flex:1;min-width:240px;">
                <i class="fas fa-search"
                    style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--color-text-tertiary);"></i>
                <input type="text" id="searchInput" placeholder="Cari event..."
                    style="width:100%;padding:10px 14px 10px 40px;border-radius:12px;border:1px solid var(--color-border);background:var(--color-surface);font-size:13px;outline:none;transition:.2s;">
            </div>
            <select id="statusFilter"
                style="padding:10px 16px;border-radius:12px;border:1px solid var(--color-border);background:var(--color-surface);font-size:13px;outline:none;cursor:pointer;color:var(--color-text-primary);">
                <option value="all">Semua Status</option>
                <option value="published">Aktif</option>
                <option value="ongoing">Berlangsung</option>
                <option value="completed">Selesai</option>
                <option value="draft">Draft</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
        </div>
    @endif

    @if($events->isEmpty())
        <div
            style="text-align:center;padding:80px 40px;background:var(--color-surface);border-radius:20px;border:2px dashed var(--color-border);">
            <div
                style="width:72px;height:72px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fas fa-calendar-plus" style="font-size:28px;color:#166534;"></i>
            </div>
            <h3 style="font-size:20px;font-weight:800;color:var(--color-text-primary);margin-bottom:8px;">Belum Ada Event</h3>
            <p style="color:var(--color-text-tertiary);margin-bottom:24px;">Mulai dengan membuat event atau olimpiade pertama
                Anda.</p>
            <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Event Sekarang
            </a>
        </div>
    @else
        {{-- Card Grid --}}
        <div class="mobile-grid-2" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
            @foreach($events as $event)
                @php
                    $statusLabel = ['draft' => 'DRAFT', 'published' => 'Aktif', 'ongoing' => 'Berlangsung', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
                    $statusColor = ['draft' => '#6b7280', 'published' => '#2563eb', 'ongoing' => '#16a34a', 'completed' => '#059669', 'cancelled' => '#dc2626'];
                    $statusBg = ['draft' => 'rgba(255,255,255,.92)', 'published' => 'rgba(219,234,254,.92)', 'ongoing' => 'rgba(220,252,231,.92)', 'completed' => 'rgba(209,250,229,.92)', 'cancelled' => 'rgba(254,226,226,.92)'];
                @endphp

                <div id="{{ $loop->first ? 'tour-index-event-card' : 'event-card-' . $event->id }}" class="event-card"
                    data-name="{{ strtolower($event->name) }}" data-status="{{ $event->status }}"
                    style="border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,.1);transition:.25s;cursor:pointer;position:relative;"
                    onclick="window.location='{{ route('organizer.events.show', $event) }}'"
                    onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 16px 40px rgba(0,0,0,.18)'"
                    onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,.1)'">

                    {{-- 3-dot Menu (Outside overflow hidden to prevent clipping) --}}
                    <div style="position:absolute;top:8px;right:8px;z-index:20;" onclick="event.stopPropagation()">
                        <button id="dd-{{ $event->id }}" onclick="toggleMenu({{ $event->id }})"
                            style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.25);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.4);color:#fff;cursor:pointer;font-size:13px;display:flex;align-items:center;justify-content:center;transition:.2s;"
                            onmouseover="this.style.background='rgba(255,255,255,.4)'"
                            onmouseout="this.style.background='rgba(255,255,255,.25)'">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div id="menu-{{ $event->id }}"
                            style="display:none;position:absolute;right:0;top:36px;background:var(--color-surface);box-shadow:0 8px 24px rgba(0,0,0,.15);border-radius:12px;padding:8px;min-width:160px;z-index:50;border:1px solid var(--color-border);">
                            <a href="{{ route('organizer.events.edit', $event) }}"
                                style="display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-text-primary);text-decoration:none;border-radius:8px;font-size:13px;font-weight:600;transition:.15s;"
                                onmouseover="this.style.background='var(--color-surface-hover)'"
                                onmouseout="this.style.background=''">
                                <i class="fas fa-pencil" style="color:var(--color-primary);width:16px;"></i> Edit Event
                            </a>
                            <a href="{{ route('organizer.participants.index', $event) }}"
                                style="display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-text-primary);text-decoration:none;border-radius:8px;font-size:13px;font-weight:600;transition:.15s;"
                                onmouseover="this.style.background='var(--color-surface-hover)'"
                                onmouseout="this.style.background=''">
                                <i class="fas fa-users" style="color:var(--color-primary);width:16px;"></i> Kelola Peserta
                            </a>
                            <div style="height:1px;background:var(--color-border);margin:6px 0;"></div>
                            <form id="delete-form-{{ $event->id }}" method="POST" action="{{ route('organizer.events.destroy', $event) }}" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="button"
                                    onclick="confirmDeleteEvent({{ $event->id }}, '{{ addslashes($event->name) }}')"
                                    style="width:100%;display:flex;align-items:center;gap:10px;padding:10px 14px;color:var(--color-danger);background:none;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:.15s;"
                                    onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background=''">
                                    <i class="fas fa-trash" style="width:16px;"></i> Hapus Event
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Inner wrapper for overflow hidden to keep border radius without clipping the dropdown menu --}}
                    <div style="border-radius:20px;overflow:hidden;">
                        {{-- Full card cover (gradient or poster) --}}
                        <div
                            style="position:relative;min-height:160px;background:linear-gradient(160deg,var(--grad-start),var(--grad-end));display:flex;flex-direction:column;justify-content:flex-end;">

                            {{-- BG Poster --}}
                            @if($event->poster_image)
                            <img src="{{ Storage::url($event->poster_image) }}" alt="{{ $event->name }}"
                                style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:.4s;"
                                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <div
                                style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,46,22,.85) 0%,rgba(5,46,22,.2) 55%,transparent 100%);">
                            </div>
                        @else
                            {{-- Decorative circles on gradient --}}
                            <div
                                style="position:absolute;top:-20px;left:-20px;width:120px;height:120px;background:rgba(255,255,255,.08);border-radius:50%;">
                            </div>
                            <div
                                style="position:absolute;bottom:-30px;right:-20px;width:100px;height:100px;background:rgba(255,255,255,.06);border-radius:50%;">
                            </div>
                            <div
                                style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.35) 0%,transparent 60%);">
                            </div>
                        @endif

                        {{-- Status badge --}}
                        <div style="position:absolute;top:12px;left:12px;z-index:3;">
                            <span
                                style="background:{{ $statusBg[$event->status] ?? 'rgba(255,255,255,.9)' }};color:{{ $statusColor[$event->status] ?? '#374151' }};padding:4px 12px;border-radius:100px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;backdrop-filter:blur(6px);">
                                {{ $statusLabel[$event->status] ?? $event->status }}
                            </span>
                        </div>


                        {{-- Event name + date inside gradient --}}


                        <div style="position:relative;z-index:2;padding:16px 18px 14px;">
                            <h3
                                style="font-size:16px;font-weight:900;color:#fff;margin:0 0 5px;line-height:1.3;text-shadow:0 1px 6px rgba(0,0,0,.4);">
                                {{ $event->name }}</h3>
                            <div
                                style="font-size:11px;color:rgba(255,255,255,.75);font-weight:600;display:flex;align-items:center;gap:5px;">
                                <i class="fas fa-calendar-alt"></i>
                                {{ $event->start_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    {{-- Stats row --}}
                    <div
                        style="background:var(--color-surface);padding:12px 14px;display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--color-border);">
                        <div style="display:flex;align-items:center;gap:14px;">
                            <div
                                style="display:flex;align-items:center;gap:5px;font-size:12px;font-weight:800;color:var(--color-text-secondary);">
                                <i class="fas fa-users" style="color:var(--color-primary);font-size:11px;"></i>
                                <span>{{ $event->participants_count }}</span>
                                <span style="font-weight:600;color:var(--color-text-tertiary);">Peserta</span>
                            </div>
                        </div>
                        <a href="{{ route('organizer.events.show', $event) }}" onclick="event.stopPropagation()"
                            style="font-size:12px;font-weight:800;color:var(--color-primary);text-decoration:none;display:flex;align-items:center;gap:4px;transition:.15s;"
                            onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
                            LIHAT <i class="fas fa-arrow-right" style="font-size:10px;"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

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