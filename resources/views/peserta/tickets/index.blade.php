@extends('layouts.app')
@section('title', 'Pesan & Bantuan')
@section('page-title', 'Pesan & Bantuan')

@section('content')

{{-- Header Banner --}}
<div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));border-radius:20px;padding:24px 32px;margin-bottom:24px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:rgba(255,255,255,.06);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-20px;left:60px;width:100px;height:100px;background:rgba(255,255,255,.04);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
            <h1 style="font-size:22px;font-weight:900;color:#fff;margin-bottom:4px;"><i class="fas fa-comments" style="margin-right:10px;opacity:.9;"></i>Pesan & Bantuan</h1>
            <p style="color:rgba(255,255,255,.7);font-size:13px;margin:0;">Riwayat pesan yang Anda kirimkan ke penyelenggara atau E-TestGo.</p>
        </div>
        <button onclick="document.getElementById('newTicketModal').style.display='flex'"
            style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);color:#fff;padding:10px 20px;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;backdrop-filter:blur(4px);transition:.2s;white-space:nowrap;"
            onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
            <i class="fas fa-plus" style="margin-right:8px;"></i>Kirim Pesan Baru
        </button>
    </div>
</div>

{{-- Ticket List --}}
<div style="border-radius:20px;overflow:hidden;border:1px solid var(--color-border);background:var(--color-surface);">

    @forelse($tickets as $ticket)
    @php
        $isReplied = !empty($ticket->reply);
        $isOpen    = $ticket->status === 'open';
        $isSuper   = $ticket->recipient_type === 'superadmin';
        $tidx      = $ticket->id;
    @endphp

    <div style="border-bottom:1px solid var(--color-border);">

        {{-- Thread Header (clickable) --}}
        <div class="ticket-header" data-target="thread-{{ $tidx }}"
            style="padding:18px 24px;display:flex;align-items:center;gap:16px;cursor:pointer;transition:background .15s;position:relative;"
            onmouseover="this.style.background='var(--color-surface-hover)'" onmouseout="this.style.background='transparent'">

            {{-- Avatar icon --}}
            <div style="width:48px;height:48px;border-radius:50%;background:{{ $isSuper ? 'linear-gradient(135deg,#1d4ed8,#3b82f6)' : 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;box-shadow:0 4px 12px {{ $isSuper ? 'rgba(59,130,246,.3)' : 'rgba(29,179,73,.25)' }};">
                @if($isSuper)
                    <img src="{{ \App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png') }}" style="height:14px;filter:brightness(0) invert(1);">
                @else
                    @if($ticket->organizer && $ticket->organizer->getAvatarUrl())
                        <img src="{{ $ticket->organizer->getAvatarUrl() }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <i class="fas fa-user-tie" style="color:#fff;font-size:18px;"></i>
                    @endif
                @endif
            </div>

            {{-- Text content --}}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px;flex-wrap:wrap;">
                    <span style="font-weight:800;font-size:14px;color:var(--color-text-primary);">
                        {{ $isSuper ? 'E-TestGo' : 'Penyelenggara Event' }}
                    </span>
                    @if(!$isOpen)
                        <span style="background:#dcfce7;color:#16a34a;font-size:10px;font-weight:700;padding:2px 8px;border-radius:100px;">
                            <i class="fas fa-check-circle" style="margin-right:2px;"></i>Selesai
                        </span>
                    @else
                        <span style="background:#fef9c3;color:#b45309;font-size:10px;font-weight:700;padding:2px 8px;border-radius:100px;">
                            <i class="fas fa-clock" style="margin-right:2px;"></i>Menunggu
                        </span>
                    @endif
                    @if($isReplied)
                        <span style="background:#dcfce7;color:#16a34a;font-size:10px;font-weight:700;padding:2px 8px;border-radius:100px;">
                            <i class="fas fa-reply" style="margin-right:2px;"></i>Ada Balasan
                        </span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--color-text-tertiary);">
                    <strong style="color:var(--color-text-secondary);">{{ $ticket->needs }}</strong>
                    <span style="margin:0 5px;">·</span>
                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:inline-block;max-width:300px;vertical-align:bottom;">{{ $ticket->message }}</span>
                </div>
                @if($ticket->event)
                <div style="font-size:11px;color:var(--color-primary);margin-top:3px;"><i class="fas fa-calendar-alt" style="margin-right:4px;"></i>{{ $ticket->event->name }}</div>
                @endif
            </div>

            {{-- Right side --}}
            <div style="text-align:right;flex-shrink:0;min-width:70px;">
                <div style="font-size:11px;color:var(--color-text-tertiary);">{{ $ticket->created_at->diffForHumans() }}</div>
                <i class="fas fa-chevron-down ticket-chevron" style="font-size:11px;color:var(--color-text-tertiary);margin-top:8px;display:block;transition:transform .25s;"></i>
            </div>
        </div>

        {{-- Thread Body (Multi-message chat) --}}
        <div id="thread-{{ $tidx }}" class="ticket-thread-body" style="display:none;border-top:1px solid var(--color-border);">

            {{-- Messages --}}
            <div style="padding:14px 16px;max-height:360px;overflow-y:auto;background:#f8fafc;display:flex;flex-direction:column;gap:10px;" id="p-msgs-{{ $tidx }}">

                @php $msgList = $ticket->messages; @endphp

                @if($msgList->count() > 0)
                    @foreach($msgList as $msg)
                    @php
                        $isSelf = $msg->sender_role === 'participant';
                        $senderLabel = $isSelf ? 'Anda' : ($isSuper ? 'E-TestGo' : 'Penyelenggara');
                        $time = $msg->created_at->format('d M, H:i');
                    @endphp
                    <div style="display:flex;flex-direction:column;align-items:{{ $isSelf ? 'flex-end' : 'flex-start' }};">
                        <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">{{ $senderLabel }} · {{ $time }}</div>
                        <div style="max-width:78%;padding:10px 14px;border-radius:{{ $isSelf ? '14px 4px 14px 14px' : '4px 14px 14px 14px' }};font-size:13px;line-height:1.6;word-break:break-word;
                            {{ $isSelf ? 'background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;box-shadow:0 4px 12px rgba(29,179,73,.18);' : 'background:#fff;border:1px solid #e2e8f0;color:var(--color-text-primary);' }}">
                            {!! nl2br(e($msg->body)) !!}
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback for old tickets without ticket_messages --}}
                    <div style="display:flex;flex-direction:column;align-items:flex-end;">
                        <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">Anda · {{ $ticket->created_at->format('d M, H:i') }}</div>
                        <div style="max-width:78%;padding:10px 14px;border-radius:14px 4px 14px 14px;font-size:13px;line-height:1.6;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;box-shadow:0 4px 12px rgba(29,179,73,.18);">
                            {!! nl2br(e($ticket->message)) !!}
                        </div>
                    </div>
                    @if($ticket->reply)
                    <div style="display:flex;flex-direction:column;align-items:flex-start;">
                        <div style="font-size:10px;color:#94a3b8;margin-bottom:3px;font-weight:600;">{{ $isSuper ? 'E-TestGo' : 'Penyelenggara' }} · {{ $ticket->replied_at?->format('d M, H:i') }}</div>
                        <div style="max-width:78%;padding:10px 14px;border-radius:4px 14px 14px 14px;font-size:13px;line-height:1.6;background:#fff;border:1px solid #e2e8f0;color:var(--color-text-primary);">
                            {!! nl2br(e($ticket->reply)) !!}
                        </div>
                    </div>
                    @else
                    <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;align-self:flex-start;">
                        <div style="display:flex;gap:3px;">
                            <span style="width:7px;height:7px;border-radius:50%;background:#94a3b8;animation:dot-bounce 1.4s infinite .0s;"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:#94a3b8;animation:dot-bounce 1.4s infinite .2s;"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:#94a3b8;animation:dot-bounce 1.4s infinite .4s;"></span>
                        </div>
                        <span style="font-size:12px;color:#64748b;">{{ $isSuper ? 'Tim E-TestGo' : 'Penyelenggara' }} akan segera merespons</span>
                    </div>
                    @endif
                @endif

            </div>

            {{-- Reply bar --}}
            <div style="padding:10px 14px;border-top:1px solid var(--color-border);background:#fff;">
                <form action="{{ route('peserta.tickets.reply', $ticket) }}" method="POST" style="display:flex;gap:8px;align-items:flex-end;">
                    @csrf
                    <textarea name="body" rows="2" required placeholder="Ketik pesan lanjutan..." style="flex:1;padding:9px 12px;border:1px solid var(--color-border);border-radius:12px;font-size:13px;font-family:inherit;resize:none;outline:none;box-sizing:border-box;transition:border .2s;" onfocus="this.style.borderColor='var(--color-primary)'" onblur="this.style.borderColor='var(--color-border)'"></textarea>
                    <button type="submit" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;border-radius:12px;padding:10px 14px;cursor:pointer;flex-shrink:0;font-size:14px;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
    @empty
    <div style="text-align:center;padding:72px 40px;">
        <div style="width:80px;height:80px;background:var(--color-surface-soft);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="fas fa-inbox" style="font-size:32px;color:#cbd5e1;"></i>
        </div>
        <h3 style="font-size:18px;font-weight:800;color:var(--color-text-secondary);margin-bottom:8px;">Belum Ada Pesan</h3>
        <p style="margin:0 0 24px;font-size:14px;color:var(--color-text-tertiary);">Anda belum pernah mengirimkan pesan apapun ke penyelenggara atau E-TestGo.</p>
        <button onclick="document.getElementById('newTicketModal').style.display='flex'"
            style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;padding:12px 24px;border-radius:12px;font-weight:700;cursor:pointer;font-size:13px;">
            <i class="fas fa-plus" style="margin-right:8px;"></i>Kirim Pesan Pertama
        </button>
    </div>
    @endforelse
</div>

{{-- New Ticket Modal --}}
<div id="newTicketModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:20px;">
    <div style="background:var(--color-surface);border-radius:24px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;box-shadow:0 32px 64px rgba(0,0,0,.25);animation:slideUp .25s ease;">

        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));padding:24px 28px;color:#fff;position:relative;border-radius:24px 24px 0 0;overflow:hidden;">
            <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:rgba(255,255,255,.07);border-radius:50%;"></div>
            <div style="display:flex;align-items:center;justify-content:space-between;position:relative;z-index:2;">
                <div>
                    <h3 style="font-size:18px;font-weight:900;margin:0 0 4px;"><i class="fas fa-paper-plane" style="margin-right:8px;"></i>Kirim Pesan</h3>
                    <p style="font-size:12px;opacity:.7;margin:0;">Pilih tujuan dan isi form berikut.</p>
                </div>
                <button onclick="document.getElementById('newTicketModal').style.display='none'"
                    style="background:rgba(255,255,255,.15);border:none;color:#fff;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div style="padding:28px;">
            <form id="inbox-ticket-form" action="{{ route('peserta.tickets.store') }}" method="POST">
                @csrf

                {{-- Recipient Selector Cards --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--color-text-secondary);margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Kirimkan ke</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <label style="cursor:pointer;display:block;" id="rt-org-label">
                            <input type="radio" name="recipient_type" value="organizer" checked class="rt-radio" style="display:none;">
                            <div class="rt-card rt-card-selected" id="rt-org-card" style="padding:16px 12px;border:2px solid var(--color-primary);border-radius:14px;background:linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02));text-align:center;transition:.2s;">
                                <i class="fas fa-user-tie" style="font-size:22px;color:var(--color-primary);margin-bottom:8px;display:block;"></i>
                                <div style="font-size:13px;font-weight:800;color:var(--color-text-primary);">Penyelenggara</div>
                                <div style="font-size:11px;color:var(--color-text-tertiary);margin-top:3px;">Kendala event / ujian</div>
                            </div>
                        </label>
                        <label style="cursor:pointer;display:block;" id="rt-super-label">
                            <input type="radio" name="recipient_type" value="superadmin" class="rt-radio" style="display:none;">
                            <div class="rt-card" id="rt-super-card" style="padding:16px 12px;border:2px solid var(--color-border);border-radius:14px;background:var(--color-surface-soft);text-align:center;transition:.2s;">
                                <img src="{{ \App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png') }}" style="height:22px;margin-bottom:8px;display:inline-block;filter:grayscale(100%);opacity:0.6;transition:all .2s;" class="rt-logo-img">
                                <div style="font-size:13px;font-weight:800;color:var(--color-text-primary);">E-TestGo</div>
                                <div style="font-size:11px;color:var(--color-text-tertiary);margin-top:3px;">Masalah teknis / akun</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Name --}}
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:5px;">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required
                        style="width:100%;padding:10px 14px;border:1px solid var(--color-border);border-radius:10px;font-size:13px;font-family:inherit;background:var(--color-surface);color:var(--color-text-primary);box-sizing:border-box;">
                </div>

                {{-- WA --}}
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:5px;">Nomor WhatsApp <span style="color:var(--color-danger)">*</span></label>
                    <input type="text" name="wa_number" value="{{ auth()->user()->phone ?? '' }}" required placeholder="08..." 
                        style="width:100%;padding:10px 14px;border:1px solid var(--color-border);border-radius:10px;font-size:13px;font-family:inherit;background:var(--color-surface);color:var(--color-text-primary);box-sizing:border-box;">
                </div>

                {{-- Event --}}
                @php
                    $myTicketEvents = \App\Models\Participant::where('user_id', auth()->id())->with('event:id,name')->get()->pluck('event')->unique('id')->filter()->values();
                @endphp
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:5px;">Event Terkait</label>
                    <select name="event_id" required style="width:100%;padding:10px 14px;border:1px solid var(--color-border);border-radius:10px;font-size:13px;font-family:inherit;background:var(--color-surface);color:var(--color-text-primary);box-sizing:border-box;">
                        <option value="">-- Pilih Event --</option>
                        @foreach($myTicketEvents as $evt)
                            <option value="{{ $evt->id }}">{{ $evt->name }}</option>
                        @endforeach
                        <option value="general">Lainnya / Pertanyaan Umum</option>
                    </select>
                </div>

                {{-- Category --}}
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:5px;">Kategori</label>
                    <select name="needs" required style="width:100%;padding:10px 14px;border:1px solid var(--color-border);border-radius:10px;font-size:13px;font-family:inherit;background:var(--color-surface);color:var(--color-text-primary);box-sizing:border-box;">
                        <option value="Kendala Login / Ujian">Kendala Login / Ujian</option>
                        <option value="Pertanyaan Seputar Event">Pertanyaan Seputar Event</option>
                        <option value="Perubahan Data">Perubahan Data</option>
                        <option value="Masalah Teknis Platform">Masalah Teknis Platform</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                {{-- Message --}}
                <div style="margin-bottom:22px;">
                    <label style="display:block;font-size:11px;font-weight:700;color:var(--color-text-secondary);margin-bottom:5px;">Pesan / Kendala <span style="color:var(--color-danger)">*</span></label>
                    <textarea name="message" required rows="4" placeholder="Jelaskan kendala Anda secara detail..." 
                        style="width:100%;padding:10px 14px;border:1px solid var(--color-border);border-radius:10px;font-size:13px;font-family:inherit;resize:none;background:var(--color-surface);color:var(--color-text-primary);box-sizing:border-box;"></textarea>
                </div>

                <button type="submit" id="btn-inbox-submit" style="width:100%;padding:14px;background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;border-radius:12px;font-weight:800;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;transition:.2s;box-shadow:0 6px 20px rgba(29,179,73,.25);">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
@keyframes slideUp { from{transform:translateY(20px);opacity:0} to{transform:translateY(0);opacity:1} }
@keyframes dot-bounce { 0%,80%,100%{transform:scale(0);opacity:.4} 40%{transform:scale(1);opacity:1} }
</style>
@endpush

@push('scripts')
<script>
// Toggle ticket threads
document.querySelectorAll('.ticket-header').forEach(function(header) {
    header.addEventListener('click', function() {
        const targetId = this.dataset.target;
        const body = document.getElementById(targetId);
        const chevron = this.querySelector('.ticket-chevron');
        if (!body) return;
        const isOpen = body.style.display === 'flex' || body.style.display === 'block';
        body.style.display = isOpen ? 'none' : 'block';
        if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    });
});

// Modal backdrop close
document.getElementById('newTicketModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

// Recipient type card toggle
document.querySelectorAll('.rt-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        // Reset all
        document.getElementById('rt-org-card').style.borderColor = 'var(--color-border)';
        document.getElementById('rt-org-card').style.background = 'var(--color-surface-soft)';
        document.getElementById('rt-super-card').style.borderColor = 'var(--color-border)';
        document.getElementById('rt-super-card').style.background = 'var(--color-surface-soft)';
        const logoImg = document.querySelector('.rt-logo-img');
        if (logoImg) {
            logoImg.style.filter = 'grayscale(100%)';
            logoImg.style.opacity = '0.6';
        }

        if (this.value === 'organizer' && this.checked) {
            document.getElementById('rt-org-card').style.borderColor = 'var(--color-primary)';
            document.getElementById('rt-org-card').style.background = 'linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02))';
        } else if (this.value === 'superadmin' && this.checked) {
            document.getElementById('rt-super-card').style.borderColor = 'var(--color-primary)';
            document.getElementById('rt-super-card').style.background = 'linear-gradient(135deg,rgba(29,179,73,.08),rgba(29,179,73,.02))';
            if (logoImg) {
                logoImg.style.filter = 'none';
                logoImg.style.opacity = '1';
            }
        }
    });
});

// Form submit AJAX
document.getElementById('inbox-ticket-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-inbox-submit');
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    btn.disabled = true;

    fetch(this.action, {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> Terkirim!';
            setTimeout(() => { window.location.reload(); }, 900);
        } else {
            btn.innerHTML = orig;
            btn.disabled = false;
            alert('Terjadi kesalahan.');
        }
    })
    .catch(() => {
        btn.innerHTML = orig;
        btn.disabled = false;
        alert('Terjadi kesalahan. Silakan coba lagi.');
    });
});
</script>
@endpush
@endsection
