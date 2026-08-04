@extends('layouts.app')
@section('title', 'Detail Organizer: ' . $organizer->name)
@section('content')

<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div class="header-container" style="margin-bottom: 0;">
        <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem; display: flex; align-items: center; gap: 0.75rem;">
            <a href="{{ route('superadmin.organizers.index') }}" style="color: #94A3B8; text-decoration: none; transition: 0.2s;" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='#94A3B8'">
                <i class="fas fa-arrow-left"></i>
            </a>
            Detail Organizer
        </h1>
        <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Melihat statistik dan event milik penyelenggara spesifik.</p>
    </div>
    
    <div>
        <form action="{{ route('superadmin.organizers.reset-tour', $organizer) }}" method="POST">
            @csrf
            <button type="submit" onclick="return confirm('Aktifkan ulang Guided Tour (Walkthrough) untuk organizer ini?')" style="background: #FFF; border: 1px solid var(--color-primary); border-radius: 10px; padding: 10px 16px; font-weight: 700; font-size: 13px; color: var(--color-primary); display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(29, 179, 73, 0.1); cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='var(--color-primary)'; this.style.color='#fff';" onmouseout="this.style.background='#FFF'; this.style.color='var(--color-primary)';">
                <i class="fas fa-play-circle"></i> Aktifkan Ulang Tour
            </button>
        </form>
    </div>
</div>

{{-- MANAJEMEN AKUN — compact bar at the top --}}
<div class="card" style="padding: 16px 20px; margin-bottom: 1.5rem;">
    <form action="{{ route('superadmin.organizers.update', $organizer) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 16px;">
            <span style="font-size: 14px; font-weight: 700; color: var(--color-text); white-space: nowrap; flex-shrink: 0;">
                <i class="fas fa-sliders-h" style="color: var(--color-primary); margin-right: 6px;"></i>Manajemen Akun
            </span>

            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                <label style="font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap;">Paket:</label>
                <select name="subscription_plan" style="padding: 6px 10px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; font-weight: 600; background: #fff; outline: none;">
                    <option value="free" {{ $organizer->subscription_plan == 'free' ? 'selected' : '' }}>Free</option>
                    <option value="starter" {{ $organizer->subscription_plan == 'starter' ? 'selected' : '' }}>Starter</option>
                    <option value="pro" {{ $organizer->subscription_plan == 'pro' ? 'selected' : '' }}>Pro</option>
                    <option value="custom" {{ $organizer->subscription_plan == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>

            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                <label style="font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap;">Aktif s/d:</label>
                <input type="date" name="subscription_expires_at" value="{{ $organizer->subscription_expires_at ? $organizer->subscription_expires_at->format('Y-m-d') : '' }}" style="padding: 6px 10px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; background: #fff; outline: none;">
            </div>

            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                <label style="font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap;">Status:</label>
                <select name="is_active" style="padding: 6px 10px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; font-weight: 600; background: #fff; outline: none;">
                    <option value="1" {{ $organizer->is_active ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$organizer->is_active ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button type="submit" style="background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); color: #fff; border: none; border-radius: 10px; padding: 8px 20px; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap; flex-shrink: 0; box-shadow: 0 4px 12px rgba(29,179,73,0.2); transition: .2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                <i class="fas fa-save" style="margin-right: 6px;"></i>Simpan
            </button>
        </div>
    </form>
</div>

{{-- MAIN CONTENT: Profile Left | Events Right --}}
<div style="display: grid; grid-template-columns: 300px 1fr; gap: 1.5rem; align-items: start;">

    {{-- LEFT COLUMN --}}
    <div>
        {{-- PROFILE CARD --}}
        <div class="card" style="text-align: center;">
            <div style="margin-bottom: 1.5rem;">
                @if($organizer->avatar_path)
                <img src="{{ $organizer->getAvatarUrl() }}" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 0 auto; display: block; border: 4px solid #F1F5F9;">
                @else
                <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--grad-start), var(--grad-end)); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 2.5rem; color: #fff; margin: 0 auto; border: 4px solid #F1F5F9;">
                    {{ substr($organizer->name, 0, 1) }}
                </div>
                @endif
            </div>

            <h2 style="font-size: 1.25rem; font-weight: 800; margin: 0 0 0.5rem; color: var(--color-text);">{{ $organizer->name }}</h2>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0 0 1.5rem;">{{ $organizer->email }}</p>

            @if($organizer->is_active)
            <div style="background: #F0FDF4; color: #16A34A; padding: 0.5rem; border-radius: 8px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle"></i> Akun Aktif
            </div>
            @else
            <div style="background: #FEF2F2; color: #EF4444; padding: 0.5rem; border-radius: 8px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; margin-bottom: 1.5rem;">
                <i class="fas fa-times-circle"></i> Akun Nonaktif
            </div>
            @endif

            <div style="text-align: left; border-top: 1px solid #F1F5F9; padding-top: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">Status Terkini</span>
                    @if($organizer->isOnline())
                        <span style="font-size: 0.8rem; font-weight: 800; color: #fff; background: #16A34A; padding: 2px 8px; border-radius: 12px;">Online</span>
                    @else
                        <span style="font-size: 0.8rem; font-weight: 800; color: #fff; background: #64748B; padding: 2px 8px; border-radius: 12px;">Offline</span>
                    @endif
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">No. WhatsApp</span>
                    <span style="font-size: 0.9rem; font-weight: 800; color: var(--color-text);">{{ $organizer->phone ?: '-' }}</span>
                </div>

                @if($organizer->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $organizer->phone) }}" target="_blank" class="btn" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; background: #25D366; color: #fff; border: none; font-weight: 700; margin-bottom: 1.5rem;">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp
                </a>
                @endif

                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">Total Event</span>
                    <span style="font-size: 0.9rem; font-weight: 800; color: var(--color-text);">{{ number_format($organizer->events_count) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">Total Peserta</span>
                    <span style="font-size: 0.9rem; font-weight: 800; color: var(--color-text);">{{ number_format($organizer->participants_count) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">IP Pendaftaran</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->register_ip ?: '-' }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">IP Login Terakhir</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->last_login_ip ?: '-' }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 600;">Terakhir Aktif</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->last_seen_at ? $organizer->last_seen_at->format('d M Y, H:i') : '-' }}</span>
                </div>
            </div>

            <div style="text-align: left; border-top: 1px solid #F1F5F9; padding-top: 1.5rem; margin-top: 1.5rem;">
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--color-text); margin-bottom: 1rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-building" style="color: var(--color-primary);"></i> Data Instansi
                </h4>
                
                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Kategori / Tipe</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text); text-transform: capitalize;">{{ $organizer->organizer_type ? str_replace('_', ' ', $organizer->organizer_type) : '-' }}</span>
                </div>
                
                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Nama Instansi</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->institution_name ?: '-' }}</span>
                </div>
                
                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Nama & Jabatan PIC</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->pic_name ?: '-' }}</span>
                    @if($organizer->pic_position)
                    <div style="font-size: 0.75rem; color: #94A3B8; margin-top: 2px;">{{ $organizer->pic_position }}</div>
                    @endif
                </div>

                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Alamat Instansi</span>
                    <span style="font-size: 0.85rem; color: var(--color-text); line-height: 1.4;">{{ $organizer->institution_address ?: '-' }}</span>
                </div>

                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Kota / Kabupaten</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->institution_city ?: '-' }}</span>
                </div>

                <div>
                    <span style="font-size: 0.75rem; color: #64748B; font-weight: 600; display: block;">Provinsi</span>
                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text);">{{ $organizer->institution_province ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT COLUMN: Event List --}}
    <div class="card">
        <h3 style="font-size: 1.1rem; font-weight: 700; margin: 0 0 1.5rem; color: var(--color-text);">Event yang Dikelola</h3>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="background: #F8FAFC; border-bottom: 1px solid var(--color-border);">
                        <th style="padding: 1rem; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Nama Event</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Tipe</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Babak</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase;">Peserta</th>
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
                        <td style="padding: 1rem; text-align: center;">
                            @if($event->isQualificationSystem())
                            <span style="background: #EFF6FF; color: #3B82F6; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">Sistem Gugur</span>
                            @else
                            <span style="background: #F8FAFC; color: #475569; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700;">Sistem Poin</span>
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
                        <td colspan="5" style="padding: 3rem; text-align: center; color: #94A3B8;">
                            <p style="margin: 0; font-weight: 600;">Penyelenggara ini belum membuat Event apapun.</p>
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
</div>

@endsection
