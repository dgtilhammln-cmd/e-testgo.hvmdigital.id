@extends('layouts.app')
@section('title', 'Laporan Kendala Peserta')
@section('page-title', 'Kendala Peserta')

@section('content')
<div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:20px;padding:28px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h1 style="font-size:24px;font-weight:900;color:#fff;margin-bottom:6px;">Laporan Kendala Peserta</h1>
            <p style="color:rgba(255,255,255,.7);font-size:13px;">Inbox pesan yang dikirimkan peserta kepada Anda.</p>
        </div>
            <div style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);border-radius:14px;padding:12px 20px;text-align:center;min-width:100px;">
                <h3 style="font-size:24px;font-weight:900;margin:0;color:#fff;">{{ $tickets->total() }}</h3>
                <span style="font-size:11px;font-weight:700;color:rgba(255,255,255,.8);text-transform:uppercase;letter-spacing:.5px;">Total Pesan</span>
            </div>
    </div>
</div>

<div style="border-radius:20px;overflow:hidden;border:1px solid var(--color-border);background:var(--color-surface);">
    @forelse($tickets as $ticket)
    @php
        $isOpen    = $ticket->status === 'open';
        $isReplied = !empty($ticket->reply);
        $isSuper   = $ticket->recipient_type === 'superadmin';
        $cleanWa = preg_replace('/[^0-9]/', '', $ticket->wa_number);
        if(substr($cleanWa, 0, 1) === '0') $cleanWa = '62' . substr($cleanWa, 1);
    @endphp

    <div style="border-bottom:1px solid var(--color-border);">
        {{-- Ticket header --}}
        <div class="ticket-header" data-target="org-thread-{{ $ticket->id }}"
            style="padding:20px 24px;display:flex;gap:16px;align-items:flex-start;cursor:pointer;transition:background .15s;position:relative;"
            onclick="toggleTicket(this)"
            onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background='transparent'">

            {{-- Status dot / avatar --}}
            <div style="width:48px;height:48px;background:{{ $isOpen ? 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' : '#cbd5e1' }};color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800;flex-shrink:0;box-shadow:{{ $isOpen ? '0 4px 12px rgba(29,179,73,.3)' : 'none' }};">
                {{ strtoupper(substr($ticket->name, 0, 1)) }}
            </div>

            {{-- Content --}}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
                    <h3 style="font-size:15px;font-weight:800;color:var(--color-text-primary);margin:0;">{{ $ticket->name }}</h3>
                    @if($isOpen && !$isReplied)
                        <span style="background:#fefce8;color:#ca8a04;padding:3px 10px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #fef08a;"><i class="fas fa-circle" style="font-size:6px;margin-right:3px;"></i>Open</span>
                    @elseif($isReplied)
                        <span style="background:#f0fdf4;color:#16a34a;padding:3px 10px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #bbf7d0;"><i class="fas fa-reply" style="margin-right:3px;"></i>Dibalas</span>
                    @else
                        <span style="background:#f1f5f9;color:#64748b;padding:3px 10px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #e2e8f0;"><i class="fas fa-check" style="margin-right:3px;"></i>Selesai</span>
                    @endif
                    @if($isSuper)
                        <span style="background:#f0fdf4;color:var(--color-primary);padding:3px 10px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #bbf7d0;"><img src="{{ \App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png') }}" style="height:10px;vertical-align:middle;margin-right:3px;">Dikirim ke E-TestGo</span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--color-text-tertiary);display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:6px;">
                    <span><i class="far fa-clock"></i> {{ $ticket->created_at->diffForHumans() }} ({{ $ticket->created_at->format('d M Y, H:i') }})</span>
                    <span><i class="fab fa-whatsapp" style="color:#25d366;"></i> {{ $ticket->wa_number }}</span>
                    @if($ticket->event)<span><i class="fas fa-calendar-alt" style="color:var(--color-primary);"></i> {{ $ticket->event->name }}</span>@endif
                </div>
                <div style="font-size:11px;font-weight:800;color:var(--color-primary);text-transform:uppercase;letter-spacing:1px;">
                    <i class="fas fa-tag"></i> {{ $ticket->needs }}
                </div>
            </div>
            <div class="ticket-btn-container" style="background:var(--color-surface-hover);padding:8px 14px;border-radius:10px;font-size:11px;font-weight:800;color:var(--color-text-secondary);display:flex;align-items:center;gap:6px;flex-shrink:0;border:1px solid var(--color-border);transition:.2s;">
                <span class="ticket-btn-text">Buka Pesan</span>
                <i class="fas fa-chevron-down ticket-chevron" style="font-size:10px;transition:transform .25s;"></i>
            </div>
        </div>

        {{-- Thread Body --}}
        <div id="org-thread-{{ $ticket->id }}" class="ticket-thread-body" style="display:none;border-top:1px solid var(--color-border);background:var(--color-surface-soft);">
            <div style="padding:20px 24px 20px 88px;display:flex;flex-direction:column;gap:16px;">

                {{-- Sent bubble --}}
                <div style="display:flex;flex-direction:column;align-items:flex-end;">
                    <div style="font-size:10px;color:var(--color-text-tertiary);margin-bottom:5px;font-weight:600;">Pesan Peserta · {{ $ticket->created_at->format('d M Y, H:i') }}</div>
                    <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;color:#166534;padding:14px 18px;border-radius:4px 18px 18px 18px;font-size:13px;line-height:1.7;max-width:80%;display:inline-block;">
                        {!! nl2br(e($ticket->message)) !!}
                    </div>
                </div>

                @if($isReplied)
                {{-- Reply bubble --}}
                <div style="display:flex;flex-direction:column;align-items:flex-start;">
                    <div style="font-size:10px;color:var(--color-text-tertiary);margin-bottom:5px;font-weight:600;">Balasan Anda · {{ $ticket->replied_at?->format('d M Y, H:i') }}</div>
                    <div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;padding:14px 18px;border-radius:18px 18px 18px 4px;font-size:13px;line-height:1.7;max-width:80%;display:inline-block;box-shadow:0 4px 12px rgba(29,179,73,.2);">
                        {!! nl2br(e($ticket->reply)) !!}
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:8px;border-top:1px dashed var(--color-border);">
                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" class="btn btn-sm" style="background:#25d366;color:#fff;border:none;box-shadow:0 4px 12px rgba(37,211,102,.2);">
                        <i class="fab fa-whatsapp"></i> Balas WhatsApp
                    </a>

                    @if(!$isReplied)
                    <button onclick="document.getElementById('reply-form-{{ $ticket->id }}').style.display = document.getElementById('reply-form-{{ $ticket->id }}').style.display === 'none' ? 'block' : 'none'"
                        class="btn btn-sm" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;">
                        <i class="fas fa-reply"></i> Balas di Platform
                    </button>
                    @endif

                    @if($isOpen)
                    <form action="{{ request()->is('superadmin*') ? route('superadmin.tickets.close', $ticket) : route('organizer.tickets.close', $ticket) }}" method="POST" style="display:inline;" data-confirm="Tutup tiket kendala ini?">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background:var(--color-surface-hover);color:var(--color-text-secondary);border:1px solid var(--color-border);">
                            <i class="fas fa-check"></i> Tandai Selesai
                        </button>
                    </form>
                    @endif
                </div>

                {{-- Reply form (inline) --}}
                @if(!$isReplied)
                <div id="reply-form-{{ $ticket->id }}" style="display:none;margin-top:4px;">
                    <form action="{{ request()->is('superadmin*') ? route('superadmin.tickets.reply', $ticket) : route('organizer.tickets.reply', $ticket) }}" method="POST">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <textarea name="reply" rows="3" required placeholder="Ketik balasan Anda..." style="width:100%;padding:12px 14px;border:1px solid var(--color-border);border-radius:12px;font-size:13px;font-family:inherit;resize:none;background:#fff;box-sizing:border-box;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;">
                            <i class="fas fa-paper-plane"></i> Kirim Balasan
                        </button>
                    </form>
                </div>
                @endif

            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px 40px;">
        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:16px;display:block;color:#cbd5e1;"></i>
        <h3 style="font-size:18px;font-weight:800;color:var(--color-text-secondary);margin-bottom:8px;">Inbox Kosong</h3>
        <p style="margin:0;font-size:14px;color:var(--color-text-tertiary);">Belum ada laporan kendala dari peserta.</p>
    </div>
    @endforelse

    @if($tickets->hasPages())
    <div style="padding:16px 20px;">
        {{ $tickets->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@push('scripts')
<script>
function toggleTicket(header) {
    const targetId = header.dataset.target;
    const body = document.getElementById(targetId);
    const chevron = header.querySelector('.ticket-chevron');
    if (!body) return;
    const isOpen = body.style.display === 'flex' || body.style.display === 'block';
    body.style.display = isOpen ? 'none' : 'block';
    if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    const textSpan = header.querySelector('.ticket-btn-text');
    if (textSpan) textSpan.innerText = isOpen ? 'Buka Pesan' : 'Tutup Pesan';
    const btnContainer = header.querySelector('.ticket-btn-container');
    if (btnContainer) {
        btnContainer.style.background = isOpen ? 'var(--color-surface-hover)' : 'linear-gradient(135deg,var(--grad-start),var(--grad-end))';
        btnContainer.style.color = isOpen ? 'var(--color-text-secondary)' : '#fff';
        btnContainer.style.borderColor = isOpen ? 'var(--color-border)' : 'transparent';
        if(chevron) chevron.style.color = isOpen ? 'var(--color-text-tertiary)' : '#fff';
    }
}
document.querySelectorAll('.ticket-header').forEach(function(header) {
    header.addEventListener('click', function() { toggleTicket(this); });
});
// Also make the Buka Pesan button not double-trigger
document.querySelectorAll('.ticket-btn-container').forEach(function(btn) {
    btn.addEventListener('click', function(e) { e.stopPropagation(); toggleTicket(this.closest('.ticket-header')); });
});
</script>
@endpush
@endsection
