@extends('layouts.app')
@section('title', 'Pesan & Bantuan')
@section('page-title', 'Pesan & Bantuan')

@section('content')

{{-- CSS for 3-Column Chat Layout --}}
@push('styles')
<style>
.chat-container {
    display: flex;
    height: calc(100vh - 120px);
    min-height: 500px;
    background: var(--color-surface);
    border-radius: 20px;
    border: 1px solid var(--color-border);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.chat-sidebar {
    width: 320px;
    border-right: 1px solid var(--color-border);
    display: flex;
    flex-direction: column;
    background: #fff;
    flex-shrink: 0;
}
.chat-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #f8fafc;
    position: relative;
}
.chat-profile {
    width: 280px;
    border-left: 1px solid var(--color-border);
    background: #fff;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}
/* Responsive behavior */
@media (max-width: 992px) {
    .chat-profile { display: none !important; }
}
@media (max-width: 768px) {
    .chat-container { flex-direction: column; height: calc(100vh - 150px); min-height: 420px; }
    .chat-sidebar { width: 100%; height: 38%; border-right: none; border-bottom: 1px solid var(--color-border); }
    .chat-sidebar.is-empty-mobile { height: 100%; border-bottom: none; }
    .chat-main { height: 62%; }
    .chat-empty-main { display: none !important; }
}

/* Sidebar List */
.chat-sidebar-header {
    padding: 20px;
    border-bottom: 1px solid var(--color-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.chat-list {
    flex: 1;
    overflow-y: auto;
}
.chat-list-item {
    padding: 16px 20px;
    display: flex;
    gap: 12px;
    cursor: pointer;
    border-bottom: 1px solid rgba(0,0,0,0.03);
    transition: background .2s;
}
.chat-list-item:hover { background: var(--color-surface-hover); }
.chat-list-item.active { background: linear-gradient(135deg, rgba(29,179,73,0.08), rgba(29,179,73,0.02)); border-left: 3px solid var(--color-primary); }

.chat-list-avatar {
    width: 44px; height: 44px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; flex-shrink: 0;
    overflow: hidden;
}

/* Chat Main */
.chat-main-header {
    padding: 16px 24px;
    background: #fff;
    border-bottom: 1px solid var(--color-border);
    display: flex;
    align-items: center;
    gap: 14px;
}
.chat-messages {
    flex: 1;
    padding: 24px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.chat-input-area {
    padding: 16px 24px;
    background: #fff;
    border-top: 1px solid var(--color-border);
}

/* Profile Right */
.profile-header {
    padding: 32px 20px 20px;
    text-align: center;
    border-bottom: 1px solid var(--color-border);
}
.profile-details {
    padding: 20px;
    flex: 1;
    overflow-y: auto;
}
.profile-detail-item {
    margin-bottom: 16px;
}
.profile-detail-label {
    font-size: 11px; color: var(--color-text-tertiary); font-weight: 700; margin-bottom: 4px; text-transform: uppercase;
}
.profile-detail-value {
    font-size: 13px; color: var(--color-text-secondary); font-weight: 600;
}

/* Bubbles */
.msg-bubble {
    max-width: 75%; padding: 12px 16px; font-size: 13.5px; line-height: 1.5; word-break: break-word;
}
.msg-self {
    align-self: flex-end;
    background: linear-gradient(135deg, var(--grad-start), var(--grad-end));
    color: #fff;
    border-radius: 16px 4px 16px 16px;
    box-shadow: 0 4px 12px rgba(29,179,73,0.18);
}
.msg-other {
    align-self: flex-start;
    background: #fff;
    color: var(--color-text-primary);
    border: 1px solid #e2e8f0;
    border-radius: 4px 16px 16px 16px;
}
.msg-time { font-size: 10px; color: #94a3b8; font-weight: 600; margin-bottom: 4px; }
.msg-self-time { text-align: right; }

@keyframes slideUp { from{transform:translateY(20px);opacity:0} to{transform:translateY(0);opacity:1} }
</style>
@endpush

<div class="chat-container">
    
    {{-- COLUMN 1: Chat List --}}
    <div class="chat-sidebar {{ $tickets->isEmpty() ? 'is-empty-mobile' : '' }}">
        <div class="chat-sidebar-header">
            <div>
                <h3 style="font-size:16px;font-weight:800;margin:0;color:var(--color-text-primary);">Pesan & Bantuan</h3>
                <p style="font-size:11px;color:var(--color-text-tertiary);margin:0;">{{ $tickets->count() }} Percakapan</p>
            </div>
            <button onclick="document.getElementById('newTicketModal').style.display='flex'"
                style="background:rgba(29,179,73,0.1);color:var(--color-primary);border:none;width:32px;height:32px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s;" title="Tulis Pesan Baru">
                <i class="fas fa-edit"></i>
            </button>
        </div>
        
        <div class="chat-list">
            @forelse($tickets as $index => $ticket)
            @php
                $isSuper   = $ticket->recipient_type === 'superadmin';
                $tidx      = $ticket->id;
                $targetName = $isSuper ? 'E-TestGo' : ($ticket->organizer ? $ticket->organizer->name : 'Penyelenggara Event');
                $targetAvatar = $isSuper ? 
                    (\App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png')) :
                    ($ticket->organizer ? $ticket->organizer->getAvatarUrl() : null);
                
                // Get last message info
                $lastMsg = $ticket->messages->last();
                $lastText = $lastMsg ? $lastMsg->body : $ticket->message;
                $lastTime = $lastMsg ? $lastMsg->created_at->diffForHumans() : $ticket->created_at->diffForHumans();
                $isOpen = $ticket->status === 'open';
                $hasUnread = $isOpen && $lastMsg && $lastMsg->sender_role !== 'participant';
            @endphp
            
            <div class="chat-list-item {{ $index === 0 ? 'active' : '' }}" id="chat-item-{{ $tidx }}" onclick="openChat('{{ $tidx }}')">
                <div class="chat-list-avatar" style="background:{{ $isSuper ? 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' : 'linear-gradient(135deg,#94a3b8,#cbd5e1)' }};">
                    @if($targetAvatar)
                        @if($isSuper)
                            <img src="{{ $targetAvatar }}" style="width:60%;height:60%;object-fit:contain;filter:brightness(0) invert(1);">
                        @else
                            <img src="{{ $targetAvatar }}" style="width:100%;height:100%;object-fit:cover;">
                        @endif
                    @else
                        <i class="fas fa-user-tie" style="font-size:16px;"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2px;">
                        <span style="font-size:13px;font-weight:700;color:var(--color-text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $targetName }}</span>
                        <span style="font-size:10px;color:var(--color-text-tertiary);white-space:nowrap;">{{ $lastTime }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:var(--color-text-tertiary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px;">
                            {{ $lastText }}
                        </span>
                        @if($hasUnread)
                            <span style="width:8px;height:8px;border-radius:50%;background:var(--color-danger);"></span>
                        @elseif(!$isOpen)
                            <i class="fas fa-check-double" style="font-size:10px;color:#10b981;"></i>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div style="padding:40px 20px;text-align:center;opacity:0.6;">
                <i class="fas fa-inbox" style="font-size:32px;color:var(--color-text-tertiary);margin-bottom:10px;"></i>
                <p style="font-size:12px;font-weight:600;">Belum ada pesan.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- DYNAMIC COLUMNS --}}
    @if($tickets->count() > 0)
        @foreach($tickets as $index => $ticket)
        @php
            $isSuper   = $ticket->recipient_type === 'superadmin';
            $tidx      = $ticket->id;
            $targetName = $isSuper ? 'E-TestGo' : ($ticket->organizer ? $ticket->organizer->name : 'Penyelenggara Event');
            $targetAvatar = $isSuper ? 
                (\App\Models\WebSetting::get('site_favicon') ? asset('storage/' . \App\Models\WebSetting::get('site_favicon')) : asset('images/logo.png')) :
                ($ticket->organizer ? $ticket->organizer->getAvatarUrl() : null);
            $isOpen = $ticket->status === 'open';
        @endphp

        {{-- COLUMN 2: Chat Main (hidden if not active) --}}
        <div class="chat-main chat-main-view" id="chat-main-{{ $tidx }}" style="display: {{ $index === 0 ? 'flex' : 'none' }};">
            
            <div class="chat-main-header">
                <div class="chat-list-avatar" style="background:{{ $isSuper ? 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' : 'linear-gradient(135deg,#94a3b8,#cbd5e1)' }};width:40px;height:40px;">
                    @if($targetAvatar)
                        @if($isSuper)
                            <img src="{{ $targetAvatar }}" style="width:60%;height:60%;object-fit:contain;filter:brightness(0) invert(1);">
                        @else
                            <img src="{{ $targetAvatar }}" style="width:100%;height:100%;object-fit:cover;">
                        @endif
                    @else
                        <i class="fas fa-user-tie" style="font-size:14px;"></i>
                    @endif
                </div>
                <div style="flex:1;">
                    <div style="font-size:14px;font-weight:800;color:var(--color-text-primary);">{{ $targetName }}</div>
                    <div style="font-size:11px;font-weight:600;color:{{ $isOpen ? '#10b981' : '#64748b' }};"><i class="fas fa-circle" style="font-size:6px;vertical-align:middle;margin-right:4px;"></i>{{ $isOpen ? 'Active' : 'Closed' }}</div>
                </div>
            </div>

            <div class="chat-messages" id="msgs-container-{{ $tidx }}">
                @php
                    $hasParticipantFirstMsg = $ticket->messages->first() && $ticket->messages->first()->sender_role === 'participant';
                @endphp
                @if(!$hasParticipantFirstMsg)
                    <div style="display:flex;flex-direction:column;align-items:flex-end;">
                        <div class="msg-time msg-self-time">Anda · {{ $ticket->created_at->format('d M, H:i') }}</div>
                        <div class="msg-bubble msg-self">{!! nl2br(e($ticket->message)) !!}</div>
                    </div>
                    @if($ticket->messages->count() == 0 && $ticket->reply)
                    <div style="display:flex;flex-direction:column;align-items:flex-start;">
                        <div class="msg-time">{{ $targetName }} · {{ $ticket->replied_at?->format('d M, H:i') }}</div>
                        <div class="msg-bubble msg-other">{!! nl2br(e($ticket->reply)) !!}</div>
                    </div>
                    @endif
                @endif
                
                @foreach($ticket->messages as $msg)
                @php
                    $isSystemMsgP = $msg->sender_role === 'system';
                    $isSelf = !$isSystemMsgP && $msg->sender_role === 'participant';
                @endphp
                @if($isSystemMsgP)
                <div style="display:flex;flex-direction:column;align-items:center;">
                    <div class="msg-bubble msg-system"><i class="fas fa-check-circle" style="margin-right:6px;"></i>{!! nl2br(e($msg->body)) !!}</div>
                </div>
                @else
                <div style="display:flex;flex-direction:column;align-items:{{ $isSelf ? 'flex-end' : 'flex-start' }};">
                    <div class="msg-time {{ $isSelf ? 'msg-self-time' : '' }}">{{ $isSelf ? 'Anda' : $targetName }} · {{ $msg->created_at->format('d M, H:i') }}</div>
                    <div class="msg-bubble {{ $isSelf ? 'msg-self' : 'msg-other' }}">
                        @if($msg->body){!! nl2br(e($msg->body)) !!}@endif
                        @if($msg->attachment_path)
                            <div style="margin-top:{{ $msg->body ? '8px' : '0' }};">
                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Lampiran" onclick="openLightbox(this.src)" style="max-width:220px;max-height:200px;border-radius:10px;cursor:zoom-in;object-fit:cover;display:block;">
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <div class="chat-input-area">
                <form action="{{ route('peserta.tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:8px;">
                    @csrf
                    <div id="attach-preview-p-{{ $tidx }}" style="display:none;padding:6px 10px;background:#f1f5f9;border-radius:12px;font-size:12px;color:var(--color-text-secondary);align-items:center;gap:8px;">
                        <i class="fas fa-image" style="color:var(--color-primary);"></i>
                        <span id="attach-name-p-{{ $tidx }}"></span>
                        <button type="button" onclick="clearAttach('p-{{ $tidx }}')" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#dc2626;font-size:12px;"><i class="fas fa-times"></i></button>
                    </div>
                    <div style="display:flex;gap:8px;align-items:flex-end;">
                        <input type="file" name="attachment" id="attach-input-p-{{ $tidx }}" accept="image/*" style="display:none;" onchange="handleAttachPreview(this, 'p-{{ $tidx }}')">
                        <button type="button" onclick="document.getElementById('attach-input-p-{{ $tidx }}').click()" style="background:var(--color-surface-soft);color:var(--color-text-secondary);border:1px solid var(--color-border);border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:.2s;" title="Lampirkan Gambar">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        <textarea name="body" rows="1" placeholder="Tulis balasan..." style="flex:1;padding:12px 16px;border:1px solid var(--color-border);border-radius:24px;font-size:13px;font-family:inherit;resize:none;outline:none;background:var(--color-surface-soft);transition:.2s;" onfocus="this.style.borderColor='var(--color-primary)';this.style.background='#fff';" onblur="this.style.borderColor='var(--color-border)';this.style.background='var(--color-surface-soft)';"></textarea>
                        <button type="submit" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));color:#fff;border:none;border-radius:50%;width:42px;height:42px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;box-shadow:0 4px 12px rgba(29,179,73,.25);transition:.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-paper-plane" style="margin-left:-2px;"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- COLUMN 3: Profile Right (hidden if not active) --}}
        <div class="chat-profile chat-profile-view" id="chat-profile-{{ $tidx }}" style="display: {{ $index === 0 ? 'flex' : 'none' }};">
            <div class="profile-header">
                <div style="width:80px;height:80px;border-radius:50%;background:{{ $isSuper ? 'linear-gradient(135deg,var(--grad-start),var(--grad-end))' : 'linear-gradient(135deg,#94a3b8,#cbd5e1)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 12px;box-shadow:0 8px 16px rgba(29,179,73,0.15);overflow:hidden;color:#fff;font-size:32px;font-weight:900;">
                    @if($targetAvatar)
                        @if($isSuper)
                            <img src="{{ $targetAvatar }}" style="width:70%;height:70%;object-fit:contain;filter:brightness(0) invert(1);">
                        @else
                            <img src="{{ $targetAvatar }}" style="width:100%;height:100%;object-fit:cover;">
                        @endif
                    @else
                        <i class="fas fa-user-tie" style="font-size:32px;"></i>
                    @endif
                </div>
                <h3 style="font-size:16px;font-weight:800;color:var(--color-text-primary);margin:0 0 4px;">{{ $targetName }}</h3>
                <p style="font-size:12px;color:var(--color-text-tertiary);margin:0;font-weight:600;">{{ $isSuper ? 'Platform Admin' : 'Event Organizer' }}</p>
                
                <div style="display:flex;justify-content:center;gap:12px;margin-top:16px;">
                    <a href="javascript:void(0)" style="width:36px;height:36px;border-radius:50%;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);border:1px solid var(--color-border);"><i class="fas fa-envelope"></i></a>
                    <a href="javascript:void(0)" style="width:36px;height:36px;border-radius:50%;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);border:1px solid var(--color-border);"><i class="fas fa-info-circle"></i></a>
                </div>
            </div>

            <div class="profile-details">
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Status Tiket</div>
                    <div class="profile-detail-value">
                        @if($isOpen)
                            <span style="color:#10b981;"><i class="fas fa-circle" style="font-size:8px;vertical-align:middle;margin-right:4px;"></i>Terbuka</span>
                        @else
                            <span style="color:#64748b;"><i class="fas fa-check-circle" style="font-size:10px;vertical-align:middle;margin-right:4px;"></i>Selesai</span>
                        @endif
                    </div>
                </div>
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Kategori</div>
                    <div class="profile-detail-value"><i class="fas fa-tag" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ $ticket->needs }}</div>
                </div>
                @if($ticket->event)
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Event Terkait</div>
                    <div class="profile-detail-value"><i class="fas fa-calendar-alt" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ $ticket->event->name }}</div>
                </div>
                @endif
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Nomor Anda</div>
                    <div class="profile-detail-value"><i class="fab fa-whatsapp" style="color:#25d366;margin-right:6px;"></i>{{ $ticket->wa_number }}</div>
                </div>
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Dibuat Pada</div>
                    <div class="profile-detail-value"><i class="far fa-clock" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ $ticket->created_at->format('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        {{-- EMPTY STATE --}}
        <div class="chat-main chat-empty-main" style="align-items:center;justify-content:center;background:#f8fafc;">
            <div style="text-align:center;opacity:0.5;">
                <i class="fas fa-comments" style="font-size:48px;color:var(--color-text-tertiary);margin-bottom:16px;"></i>
                <h3 style="font-size:18px;font-weight:700;color:var(--color-text-secondary);margin:0;">Mulai Percakapan</h3>
                <p style="font-size:13px;color:var(--color-text-tertiary);max-width:240px;margin:8px auto 0;">Pilih tiket di sebelah kiri atau buat pesan baru.</p>
            </div>
        </div>
        <div class="chat-profile" style="background:#fff;"></div>
    @endif

</div>

{{-- Lightbox Modal --}}
<div id="lightbox-modal" onclick="closeLightbox()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.88);z-index:9999;align-items:center;justify-content:center;cursor:zoom-out;">
    <button onclick="closeLightbox()" style="position:absolute;top:16px;right:20px;background:rgba(255,255,255,0.15);border:none;color:#fff;font-size:22px;width:44px;height:44px;border-radius:50%;cursor:pointer;z-index:10000;"><i class="fas fa-times"></i></button>
    <img id="lightbox-img" src="" alt="Lampiran" style="max-width:92vw;max-height:88vh;border-radius:12px;object-fit:contain;box-shadow:0 8px 40px rgba(0,0,0,.5);">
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
                <button type="button" onclick="document.getElementById('newTicketModal').style.display='none'"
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

@push('scripts')
<script>
// Lightbox
window.openLightbox = function(src) {
    const modal = document.getElementById('lightbox-modal');
    const img   = document.getElementById('lightbox-img');
    img.src = src;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
};
window.closeLightbox = function() {
    document.getElementById('lightbox-modal').style.display = 'none';
    document.getElementById('lightbox-img').src = '';
    document.body.style.overflow = '';
};
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeLightbox(); });

// Attachment preview
window.handleAttachPreview = function(input, tid) {
    const preview = document.getElementById('attach-preview-' + tid);
    const name    = document.getElementById('attach-name-' + tid);
    if (input.files && input.files[0]) {
        name.textContent = input.files[0].name;
        preview.style.display = 'flex';
    }
};
window.clearAttach = function(tid) {
    const input   = document.getElementById('attach-input-' + tid);
    const preview = document.getElementById('attach-preview-' + tid);
    input.value = '';
    preview.style.display = 'none';
};

window.openChat = function(id) {
    // Hide all main and profile views
    document.querySelectorAll('.chat-main-view').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.chat-profile-view').forEach(el => el.style.display = 'none');
    
    // Remove active class from sidebar list
    document.querySelectorAll('.chat-list-item').forEach(el => el.classList.remove('active'));
    
    // Show selected
    const mainView = document.getElementById('chat-main-' + id);
    const profileView = document.getElementById('chat-profile-' + id);
    const listItem = document.getElementById('chat-item-' + id);
    
    if(mainView) mainView.style.display = 'flex';
    if(profileView) profileView.style.display = 'flex';
    if(listItem) listItem.classList.add('active');
    
    // Scroll to bottom
    const msgContainer = document.getElementById('msgs-container-' + id);
    if(msgContainer) {
        msgContainer.scrollTop = msgContainer.scrollHeight;
    }
};

// Initial scroll to bottom for the active chat
document.addEventListener('DOMContentLoaded', function() {
    const activeMsgContainer = document.querySelector('.chat-main-view[style*="display: flex"] .chat-messages');
    if(activeMsgContainer) {
        activeMsgContainer.scrollTop = activeMsgContainer.scrollHeight;
    }

    // Auto open chat if redirected from reply
    @if(session('open_chat'))
        setTimeout(() => {
            if(typeof openChat === 'function') {
                openChat({{ session('open_chat') }});
            }
        }, 50);
    @endif
});

// Modal backdrop close
document.getElementById('newTicketModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

// Recipient type card toggle
document.querySelectorAll('.rt-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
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
