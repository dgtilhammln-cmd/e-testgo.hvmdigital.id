@extends('layouts.app')
@section('title', 'Pesan Peserta')
@section('page-title', 'Pesan Peserta')

@section('content')

{{-- Header --}}
<div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:20px;padding:24px 28px;margin-bottom:24px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h1 style="font-size:22px;font-weight:900;color:#fff;margin-bottom:4px;"><i class="fas fa-comments" style="margin-right:10px;"></i>Pesan Peserta</h1>
            <p style="color:rgba(255,255,255,.75);font-size:13px;margin:0;">Balas langsung pesan dari peserta seperti chat.</p>
        </div>
        <div style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);border-radius:14px;padding:10px 18px;text-align:center;">
            <h3 style="font-size:22px;font-weight:900;margin:0;color:#fff;">{{ $tickets->total() }}</h3>
            <span style="font-size:10px;font-weight:700;color:rgba(255,255,255,.8);text-transform:uppercase;letter-spacing:.5px;">Total Pesan</span>
        </div>
    </div>
</div>

{{-- Ticket List --}}
<div style="border-radius:20px;overflow:hidden;border:1px solid var(--color-border);background:var(--color-surface);">
    @forelse($tickets as $ticket)
    @php
        $isOpen   = $ticket->status === 'open';
        $isSuper  = $ticket->recipient_type === 'superadmin';
        $messages = $ticket->messages;
        $hasReply = $messages->where('sender_role','!=','participant')->count() > 0;
        $cleanWa  = preg_replace('/\D/','',$ticket->wa_number);
        if(substr($cleanWa,0,1)==='0') $cleanWa='62'.substr($cleanWa,1);
    @endphp

    <div style="border-bottom:1px solid var(--color-border);">

        {{-- Ticket Header (click to open chat) --}}
        <div onclick="toggleChat('chat-{{ $ticket->id }}')" id="hdr-{{ $ticket->id }}"
            style="padding:16px 20px;display:flex;gap:14px;align-items:center;cursor:pointer;transition:background .15s;user-select:none;"
            onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background='transparent'">

            {{-- Avatar --}}
            <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900;color:#fff;flex-shrink:0;box-shadow:0 4px 10px rgba(29,179,73,.25);">
                {{ strtoupper(substr($ticket->name,0,1)) }}
            </div>

            {{-- Info --}}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:3px;">
                    <span style="font-size:14px;font-weight:800;color:var(--color-text-primary);">{{ $ticket->name }}</span>
                    @if($isOpen && !$hasReply)
                        <span style="background:#fefce8;color:#b45309;padding:2px 8px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #fef08a;"><i class="fas fa-circle" style="font-size:5px;margin-right:3px;"></i>Menunggu Balasan</span>
                    @elseif($hasReply && $isOpen)
                        <span style="background:#f0fdf4;color:#16a34a;padding:2px 8px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #bbf7d0;"><i class="fas fa-reply" style="margin-right:3px;"></i>Aktif</span>
                    @else
                        <span style="background:#f1f5f9;color:#64748b;padding:2px 8px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #e2e8f0;"><i class="fas fa-check" style="margin-right:3px;"></i>Selesai</span>
                    @endif
                    @if($isSuper)
                        <span style="background:#f0fdf4;color:var(--color-primary);padding:2px 8px;border-radius:100px;font-size:10px;font-weight:700;border:1px solid #bbf7d0;">
                            <img src="{{ \App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png') }}" style="height:10px;vertical-align:middle;margin-right:3px;">E-TestGo
                        </span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--color-text-tertiary);display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <span><i class="fas fa-tag" style="color:var(--color-primary);margin-right:3px;"></i>{{ $ticket->needs }}</span>
                    @if($ticket->event)<span><i class="fas fa-calendar-alt" style="color:var(--color-primary);margin-right:3px;"></i>{{ $ticket->event->name }}</span>@endif
                    <span><i class="fab fa-whatsapp" style="color:#25d366;margin-right:3px;"></i>{{ $ticket->wa_number }}</span>
                </div>
            </div>

            {{-- Right: time + open indicator --}}
            <div style="text-align:right;flex-shrink:0;">
                <div style="font-size:11px;color:var(--color-text-tertiary);margin-bottom:4px;">{{ $ticket->created_at->diffForHumans() }}</div>
                <div style="display:flex;align-items:center;gap:4px;justify-content:flex-end;">
                    <span style="font-size:11px;font-weight:700;color:var(--color-text-tertiary);" class="hdr-label-{{ $ticket->id }}">Buka Chat</span>
                    <i class="fas fa-chevron-down" style="font-size:10px;color:var(--color-text-tertiary);transition:transform .25s;" id="chev-{{ $ticket->id }}"></i>
                </div>
            </div>
        </div>

        {{-- CHAT PANEL --}}
        <div id="chat-{{ $ticket->id }}" style="display:none;border-top:1px solid var(--color-border);">

            {{-- Chat messages --}}
            <div style="padding:16px 20px;max-height:400px;overflow-y:auto;background:#f8fafc;display:flex;flex-direction:column;gap:10px;" id="msgs-{{ $ticket->id }}">

                @forelse($messages as $msg)
                @php
                    $isSelf = in_array($msg->sender_role, ['organizer','superadmin']);
                    $senderLabel = $isSelf ? 'Anda' : $ticket->name;
                    $time = $msg->created_at->format('d M, H:i');
                @endphp

                <div style="display:flex;flex-direction:column;align-items:{{ $isSelf ? 'flex-end' : 'flex-start' }};">
                    <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">{{ $senderLabel }} · {{ $time }}</div>
                    <div style="max-width:75%;padding:10px 14px;border-radius:{{ $isSelf ? '14px 4px 14px 14px' : '4px 14px 14px 14px' }};font-size:13px;line-height:1.6;word-break:break-word;
                        {{ $isSelf ? 'background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;box-shadow:0 4px 12px rgba(29,179,73,.2);' : 'background:#fff;border:1px solid #e2e8f0;color:var(--color-text-primary);' }}">
                        {!! nl2br(e($msg->body)) !!}
                    </div>
                </div>

                @empty
                {{-- Fallback: show original ticket message --}}
                <div style="display:flex;flex-direction:column;align-items:flex-start;">
                    <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">{{ $ticket->name }} · {{ $ticket->created_at->format('d M, H:i') }}</div>
                    <div style="max-width:75%;padding:10px 14px;border-radius:4px 14px 14px 14px;font-size:13px;line-height:1.6;background:#fff;border:1px solid #e2e8f0;color:var(--color-text-primary);">
                        {!! nl2br(e($ticket->message)) !!}
                    </div>
                </div>
                @if($ticket->reply)
                <div style="display:flex;flex-direction:column;align-items:flex-end;">
                    <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">Anda · {{ $ticket->replied_at?->format('d M, H:i') }}</div>
                    <div style="max-width:75%;padding:10px 14px;border-radius:14px 4px 14px 14px;font-size:13px;line-height:1.6;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;box-shadow:0 4px 12px rgba(29,179,73,.2);">
                        {!! nl2br(e($ticket->reply)) !!}
                    </div>
                </div>
                @endif
                @endforelse
            </div>

            {{-- Chat Input Bar --}}
            <div style="padding:12px 16px;border-top:1px solid var(--color-border);background:#fff;">
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:8px;">
                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" style="background:#25d366;color:#fff;border:none;border-radius:8px;padding:6px 12px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                        <i class="fab fa-whatsapp"></i> WA
                    </a>
                    @if($isOpen)
                    <form action="{{ request()->is('superadmin*') ? route('superadmin.tickets.close',$ticket) : route('organizer.tickets.close',$ticket) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;border-radius:8px;padding:6px 12px;font-size:12px;font-weight:700;cursor:pointer;">
                            <i class="fas fa-check"></i> Tandai Selesai
                        </button>
                    </form>
                    @endif
                </div>

                <form action="{{ request()->is('superadmin*') ? route('superadmin.tickets.reply',$ticket) : route('organizer.tickets.reply',$ticket) }}" method="POST" style="display:flex;gap:8px;align-items:flex-end;">
                    @csrf
                    <textarea name="body" rows="2" required placeholder="Ketik balasan..." style="flex:1;padding:10px 14px;border:1px solid var(--color-border);border-radius:12px;font-size:13px;font-family:inherit;resize:none;outline:none;box-sizing:border-box;transition:border .2s;" onfocus="this.style.borderColor='var(--color-primary)'" onblur="this.style.borderColor='var(--color-border)'"></textarea>
                    <button type="submit" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;border-radius:12px;padding:10px 16px;cursor:pointer;flex-shrink:0;display:flex;align-items:center;gap:6px;font-size:13px;font-weight:700;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
    @empty
    <div style="text-align:center;padding:60px 40px;">
        <i class="fas fa-comments" style="font-size:48px;margin-bottom:16px;display:block;color:#cbd5e1;"></i>
        <h3 style="font-size:18px;font-weight:800;color:var(--color-text-secondary);margin-bottom:8px;">Belum Ada Pesan</h3>
        <p style="margin:0;font-size:14px;color:var(--color-text-tertiary);">Belum ada pesan dari peserta.</p>
    </div>
    @endforelse

    @if($tickets->hasPages())
    <div style="padding:16px 20px;">{{ $tickets->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

@push('scripts')
<script>
function toggleChat(id) {
    const panel = document.getElementById(id);
    const ticketId = id.replace('chat-','');
    const chev = document.getElementById('chev-' + ticketId);
    const lbl  = document.querySelector('.hdr-label-' + ticketId);
    const isOpen = panel.style.display !== 'none';
    panel.style.display = isOpen ? 'none' : 'block';
    if (chev) chev.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    if (lbl)  lbl.innerText = isOpen ? 'Buka Chat' : 'Tutup Chat';
    if (!isOpen) {
        // Auto-scroll to bottom of messages
        const msgs = document.getElementById('msgs-' + ticketId);
        if (msgs) msgs.scrollTop = msgs.scrollHeight;
    }
}

// Auto-open if success message present (after reply)
@if(session('success'))
// Find the last replied ticket by checking URL or first open one
const panels = document.querySelectorAll('[id^="chat-"]');
if (panels.length > 0) {
    // open the first ticket
    // toggleChat(panels[0].id); // optional auto-open
}
@endif
</script>
@endpush
@endsection
