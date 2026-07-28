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
    .chat-container {
        position: fixed;
        inset: 0;
        top: var(--topbar-height, 64px);
        bottom: 60px; /* bottom nav bar */
        left: 0;
        right: 0;
        height: auto;
        min-height: unset;
        border-radius: 0;
        border: none;
        overflow: hidden;
        z-index: 1;
    }
    .chat-container.chat-active {
        bottom: 0; /* Cover bottom nav */
        z-index: 200; /* Above bottom nav */
    }
    .chat-sidebar {
        width: 100%;
        height: 100%;
        position: absolute;
        inset: 0;
        border-right: none;
        border-bottom: none;
        transition: transform 0.3s ease;
        z-index: 2;
    }
    .chat-main {
        width: 100%;
        height: 100%;
        position: absolute;
        inset: 0;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        z-index: 3;
    }
    .chat-main.mobile-open {
        transform: translateX(0);
    }
    .mobile-back-btn {
        display: flex !important;
    }
}
@media (min-width: 769px) {
    .mobile-back-btn { display: none !important; }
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
.msg-system {
    align-self: center;
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    padding: 10px 16px;
    max-width: 90%;
    text-align: center;
    font-style: italic;
}
</style>
@endpush

<div class="chat-container">
    
    {{-- COLUMN 1: Chat List --}}
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <div>
                <h3 style="font-size:16px;font-weight:800;margin:0;color:var(--color-text-primary);">Pesan Masuk</h3>
                <p style="font-size:11px;color:var(--color-text-tertiary);margin:0;">Total {{ $tickets->total() }} Pesan</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                @if(request()->is('superadmin*'))
                <div style="position:relative;">
                    <button onclick="document.getElementById('delete-dropdown').classList.toggle('show')" style="background:#fee2e2;color:#dc2626;border:none;border-radius:8px;padding:6px 10px;font-size:11px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:4px;transition:.2s;" title="Hapus Chat"><i class="fas fa-trash"></i></button>
                    <div id="delete-dropdown" style="display:none;position:absolute;right:0;top:36px;background:#fff;border:1px solid var(--color-border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.12);min-width:200px;z-index:100;padding:8px 0;">
                        <div style="padding:8px 14px;font-size:10px;font-weight:800;color:var(--color-text-tertiary);text-transform:uppercase;">Hapus Riwayat Chat</div>
                        <form method="POST" action="{{ route('superadmin.tickets.delete-all-organizer') }}" onsubmit="return confirm('Hapus semua chat dari Organizer?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="width:100%;text-align:left;padding:10px 14px;background:none;border:none;font-size:13px;font-weight:600;color:#dc2626;cursor:pointer;display:flex;align-items:center;gap:8px;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                                <i class="fas fa-building" style="width:14px;"></i> Semua Chat Organizer
                            </button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.tickets.delete-all-participant') }}" onsubmit="return confirm('Hapus semua chat dari Peserta?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="width:100%;text-align:left;padding:10px 14px;background:none;border:none;font-size:13px;font-weight:600;color:#dc2626;cursor:pointer;display:flex;align-items:center;gap:8px;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                                <i class="fas fa-users" style="width:14px;"></i> Semua Chat Peserta
                            </button>
                        </form>
                        <hr style="margin:4px 0;border:none;border-top:1px solid var(--color-border);">
                        <form method="POST" action="{{ route('superadmin.tickets.delete-all') }}" onsubmit="return confirm('HAPUS SEMUA riwayat chat? Tindakan ini tidak bisa dibatalkan!')">
                            @csrf @method('DELETE')
                            <button type="submit" style="width:100%;text-align:left;padding:10px 14px;background:none;border:none;font-size:13px;font-weight:700;color:#7f1d1d;cursor:pointer;display:flex;align-items:center;gap:8px;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                                <i class="fas fa-bomb" style="width:14px;"></i> Hapus Semua Chat
                            </button>
                        </form>
                    </div>
                </div>
                @endif
                <div style="background:var(--color-surface-soft);padding:6px 10px;border-radius:8px;font-size:11px;font-weight:700;color:var(--color-text-secondary);"><i class="fas fa-inbox" style="margin-right:4px;"></i>Semua Pesan</div>
            </div>
        </div>

        
        <div class="chat-list">
            @php
                // Compute developer logo once for all tickets
                $_devAppIcon = \App\Models\WebSetting::get('app_icon');
                $_devFavicon = \App\Models\WebSetting::get('site_favicon');
                $_devLogo    = \App\Models\WebSetting::get('site_logo');
                $devLogoUrl  = $_devAppIcon ? asset('storage/'.$_devAppIcon) : ($_devFavicon ? asset('storage/'.$_devFavicon) : ($_devLogo ? asset('storage/'.$_devLogo) : asset('images/logo.png')));
            @endphp
            @forelse($tickets as $index => $ticket)
            @php
                $tidx = $ticket->id;
                $isOpen = $ticket->status === 'open';
                $isSidebarDevChat = $ticket->recipient_type === 'superadmin' && auth()->user()->isOrganizer();
                
                // Get last message info
                $lastMsg = $ticket->messages->last();
                $lastText = $lastMsg ? $lastMsg->body : $ticket->message;
                $lastTime = $lastMsg ? $lastMsg->created_at->diffForHumans() : $ticket->created_at->diffForHumans();
                $hasReply = $ticket->messages->where('sender_role','!=','participant')->count() > 0;
                $isUnread = $isOpen && !$hasReply; // Needs action
            @endphp
            
            <div class="chat-list-item {{ $index === 0 ? 'active' : '' }}" id="chat-item-{{ $tidx }}" onclick="openChat('{{ $tidx }}')">
                @if($isSidebarDevChat)
                    <div class="chat-list-avatar" style="background:#f1f5f9;overflow:hidden;">
                        <img src="{{ $devLogoUrl }}" style="width:100%;height:100%;object-fit:contain;padding:4px;">
                    </div>
                @else
                    <div class="chat-list-avatar" style="background:linear-gradient(135deg,var(--grad-start),var(--grad-end));">
                        @if($ticket->sender && $ticket->sender->getAvatarUrl())
                            <img src="{{ $ticket->sender->getAvatarUrl() }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            {{ strtoupper(substr($ticket->name,0,1)) }}
                        @endif
                    </div>
                @endif
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2px;">
                        <span style="font-size:13px;font-weight:700;color:var(--color-text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:4px;">
                            {{ $isSidebarDevChat ? 'E-TestGo (Developer)' : $ticket->name }}
                            @if(request()->is('superadmin*'))
                                @if($ticket->recipient_type === 'superadmin')
                                    <span style="font-size:8px;background:#fefce8;color:#b45309;padding:2px 4px;border-radius:4px;border:1px solid #fef08a;">E-TestGo</span>
                                @else
                                    <span style="font-size:8px;background:#f1f5f9;color:#64748b;padding:2px 4px;border-radius:4px;border:1px solid #e2e8f0;">Organizer</span>
                                @endif
                            @endif
                        </span>
                        <span style="font-size:10px;color:var(--color-text-tertiary);white-space:nowrap;">{{ $lastTime }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:var(--color-text-tertiary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px;font-weight:{{ $isUnread ? '700' : '400' }};">
                            {{ $lastText }}
                        </span>
                        @if($isUnread)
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
            
            @if($tickets->hasPages())
            <div style="padding:16px 20px;border-top:1px solid var(--color-border);">{{ $tickets->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>

    {{-- DYNAMIC COLUMNS --}}
    @if($tickets->count() > 0)
        @foreach($tickets as $index => $ticket)
        @php
            $tidx = $ticket->id;
            $isOpen = $ticket->status === 'open';
            $cleanWa = preg_replace('/\D/','',$ticket->wa_number);
            if(substr($cleanWa,0,1)==='0') $cleanWa='62'.substr($cleanWa,1);
            $actionReply = request()->is('superadmin*') ? route('superadmin.tickets.reply',$ticket) : route('organizer.tickets.reply',$ticket);
            $actionClose = request()->is('superadmin*') ? route('superadmin.tickets.close',$ticket) : route('organizer.tickets.close',$ticket);
        @endphp

        {{-- COLUMN 2: Chat Main (hidden if not active) --}}
        @php
            $isDevChat = $ticket->recipient_type === 'superadmin' && auth()->user()->isOrganizer();
            $headerName = $isDevChat ? 'E-TestGo (Developer)' : $ticket->name;
            // Use app_icon / site_favicon / site_logo as developer avatar
            $devAppIcon = \App\Models\WebSetting::get('app_icon');
            $devFavicon = \App\Models\WebSetting::get('site_favicon');
            $devLogo    = \App\Models\WebSetting::get('site_logo');
            $devLogoUrl = $devAppIcon ? asset('storage/'.$devAppIcon) : ($devFavicon ? asset('storage/'.$devFavicon) : ($devLogo ? asset('storage/'.$devLogo) : asset('images/logo.png')));
            $headerBg = $isDevChat ? '#f1f5f9' : 'linear-gradient(135deg,var(--grad-start),var(--grad-end))';
            $headerAvatar = $isDevChat ? $devLogoUrl : ($ticket->sender?->getAvatarUrl());
            $headerInitial = $isDevChat ? 'E' : strtoupper(substr($ticket->name, 0, 1));
        @endphp
        <div class="chat-main chat-main-view {{ $index === 0 ? 'mobile-open' : '' }}" id="chat-main-{{ $tidx }}" style="display: {{ $index === 0 ? 'flex' : 'none' }};">
            
            <div class="chat-main-header">
                {{-- Mobile back button --}}
                <button class="mobile-back-btn" onclick="closeMobileChat()" style="display:none;align-items:center;justify-content:center;width:36px;height:36px;background:none;border:none;cursor:pointer;border-radius:10px;margin-right:4px;color:var(--color-text-secondary);transition:.2s;" onmouseover="this.style.background='var(--color-surface-soft)'" onmouseout="this.style.background='none'">
                    <i class="fas fa-arrow-left" style="font-size:16px;"></i>
                </button>
                <div class="chat-list-avatar" style="background:{{ $headerBg }};width:40px;height:40px;">
                    @if($headerAvatar)
                        <img src="{{ $headerAvatar }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        {{ $headerInitial }}
                    @endif
                </div>
                <div style="flex:1;">
                    <div style="font-size:14px;font-weight:800;color:var(--color-text-primary);">{{ $headerName }}</div>
                    <div style="font-size:11px;font-weight:600;color:{{ $isOpen ? '#10b981' : '#64748b' }};"><i class="fas fa-circle" style="font-size:6px;vertical-align:middle;margin-right:4px;"></i>{{ $isOpen ? 'Active' : 'Closed' }}</div>
                </div>
                <div style="display:flex;gap:8px;">
                    @if(request()->is('superadmin*'))
                        <form action="{{ route('superadmin.tickets.delete', $ticket->id) }}" method="POST" onsubmit="return confirm('Hapus tiket ini dan seluruh pesannya secara permanen?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:.2s;" onmouseover="this.style.background='#fecaca'"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    @endif
                    @if(!$isDevChat)
                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" style="background:#25d366;color:#fff;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;box-shadow:0 4px 10px rgba(37,211,102,.2);"><i class="fab fa-whatsapp"></i> Chat WA</a>
                    @endif
                    @if($isOpen)
                    <form action="{{ $actionClose }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:.2s;" onmouseover="this.style.background='#e2e8f0'"><i class="fas fa-check"></i> Selesai</button>
                    </form>
                    @endif
                </div>
            </div>

            <div class="chat-messages" id="msgs-container-{{ $tidx }}">
                @php
                    $hasFirstMsg = $ticket->messages->count() > 0 && $ticket->messages->first()->created_at->diffInSeconds($ticket->created_at) < 60;
                @endphp
                @if(!$hasFirstMsg)
                    @php
                        $isSelfFallback = auth()->user()->isParticipant() && $ticket->user_id === auth()->id();
                        $senderNameFallback = $isSelfFallback ? 'Anda' : $ticket->name;
                    @endphp
                    <div style="display:flex;flex-direction:column;align-items:{{ $isSelfFallback ? 'flex-end' : 'flex-start' }};">
                        <div class="msg-time {{ $isSelfFallback ? 'msg-self-time' : '' }}">{{ $senderNameFallback }} · {{ $ticket->created_at->format('d M, H:i') }}</div>
                        <div class="msg-bubble {{ $isSelfFallback ? 'msg-self' : 'msg-other' }}">{!! nl2br(e($ticket->message)) !!}</div>
                    </div>
                    @if($ticket->messages->count() == 0 && $ticket->reply)
                        @php
                            $isReplySelf = !auth()->user()->isParticipant();
                            $replySender = $isReplySelf ? 'Anda' : ($ticket->recipient_type === 'superadmin' ? 'E-TestGo' : 'Organizer');
                        @endphp
                        <div style="display:flex;flex-direction:column;align-items:{{ $isReplySelf ? 'flex-end' : 'flex-start' }};">
                            <div class="msg-time {{ $isReplySelf ? 'msg-self-time' : '' }}">{{ $replySender }} · {{ $ticket->replied_at?->format('d M, H:i') }}</div>
                            <div class="msg-bubble {{ $isReplySelf ? 'msg-self' : 'msg-other' }}">{!! nl2br(e($ticket->reply)) !!}</div>
                        </div>
                    @endif
                @endif
                
                @foreach($ticket->messages as $msg)
                @php
                    if ($msg->sender_role === 'system') {
                        $isSelf = false;
                        $isSystemMsg = true;
                        $senderName = 'Sistem';
                    } else {
                        $isSystemMsg = false;
                        if (auth()->user()->isSuperadmin()) {
                            $isSelf = $msg->sender_role === 'superadmin';
                            $senderName = $isSelf ? 'Anda' : ($msg->sender_role === 'organizer' ? 'Organizer' : $ticket->name);
                        } elseif (auth()->user()->isOrganizer()) {
                            $isSelf = $msg->sender_role === 'organizer';
                            $senderName = $isSelf ? 'Anda' : ($msg->sender_role === 'superadmin' ? 'E-TestGo (Developer)' : $ticket->name);
                        } else {
                            $isSelf = $msg->sender_role === 'participant';
                            $senderName = $isSelf ? 'Anda' : ($msg->sender_role === 'superadmin' ? 'E-TestGo' : 'Organizer');
                        }
                    }
                @endphp
                @if($isSystemMsg)
                <div style="display:flex;flex-direction:column;align-items:center;">
                    <div class="msg-bubble msg-system"><i class="fas fa-check-circle" style="margin-right:6px;"></i>{!! nl2br(e($msg->body)) !!}</div>
                </div>
                @else
                <div style="display:flex;flex-direction:column;align-items:{{ $isSelf ? 'flex-end' : 'flex-start' }};">
                    <div class="msg-time {{ $isSelf ? 'msg-self-time' : '' }}">{{ $senderName }} · {{ $msg->created_at->format('d M, H:i') }}</div>
                    <div class="msg-bubble {{ $isSelf ? 'msg-self' : 'msg-other' }}">
                        @if($msg->body)
                            {!! nl2br(e($msg->body)) !!}
                        @endif
                        @if($msg->attachment_path)
                            <div style="margin-top:{{ $msg->body ? '8px' : '0' }};">
                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" 
                                     alt="Lampiran" 
                                     onclick="openLightbox(this.src)" 
                                     style="max-width:220px;max-height:200px;border-radius:10px;cursor:zoom-in;object-fit:cover;display:block;">
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <div class="chat-input-area">
                <form action="{{ $actionReply }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:8px;">
                    @csrf
                    {{-- Attachment preview --}}
                    <div id="attach-preview-{{ $tidx }}" style="display:none;padding:6px 10px;background:#f1f5f9;border-radius:12px;font-size:12px;color:var(--color-text-secondary);align-items:center;gap:8px;">
                        <i class="fas fa-image" style="color:var(--color-primary);"></i>
                        <span id="attach-name-{{ $tidx }}"></span>
                        <button type="button" onclick="clearAttach('{{ $tidx }}')" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#dc2626;font-size:12px;"><i class="fas fa-times"></i></button>
                    </div>
                    <div style="display:flex;gap:8px;align-items:flex-end;">
                        {{-- Hidden file input --}}
                        <input type="file" name="attachment" id="attach-input-{{ $tidx }}" accept="image/*" style="display:none;" onchange="handleAttachPreview(this, '{{ $tidx }}')">
                        {{-- Paperclip button --}}
                        <button type="button" onclick="document.getElementById('attach-input-{{ $tidx }}').click()" style="background:var(--color-surface-soft);color:var(--color-text-secondary);border:1px solid var(--color-border);border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:.2s;" title="Lampirkan Gambar">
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
        @php
            // Determine who the "other person" is in this conversation
            $isDeveloperChat = $ticket->recipient_type === 'superadmin' && auth()->user()->isOrganizer();
            $isParticipantSenderChat = !$isDeveloperChat;
            
            $profileName = $isDeveloperChat ? 'E-TestGo (Developer)' : $ticket->name;
            $profileRole = $isDeveloperChat ? 'Tim Developer' : 'Peserta Event';
            
            if ($isDeveloperChat) {
                // Use PWA logo from WebSetting
                $profileAvatar = $devLogoUrl; // already computed above
                $profileAvatarBg = '#f1f5f9'; // light background for logo
            } else {
                $profileAvatar = ($ticket->sender && $ticket->sender->getAvatarUrl()) ? $ticket->sender->getAvatarUrl() : null;
                $profileAvatarBg = 'linear-gradient(135deg,var(--grad-start),var(--grad-end))';
            }
            $profileInitial = $isDeveloperChat ? 'E' : strtoupper(substr($ticket->name, 0, 1));
        @endphp
        <div class="chat-profile chat-profile-view" id="chat-profile-{{ $tidx }}" style="display: {{ $index === 0 ? 'flex' : 'none' }};">
            <div class="profile-header">
                <div style="width:80px;height:80px;border-radius:50%;background:{{ $profileAvatarBg }};display:flex;align-items:center;justify-content:center;margin:0 auto 12px;box-shadow:0 8px 16px rgba(29,179,73,0.15);overflow:hidden;{{ $isDeveloperChat ? '' : 'color:#fff;font-size:32px;font-weight:900;' }}">
                    @if($profileAvatar)
                        <img src="{{ $profileAvatar }}" style="width:100%;height:100%;object-fit:{{ $isDeveloperChat ? 'contain' : 'cover' }};{{ $isDeveloperChat ? 'padding:8px;' : '' }}">
                    @else
                        {{ $profileInitial }}
                    @endif
                </div>
                <h3 style="font-size:16px;font-weight:800;color:var(--color-text-primary);margin:0 0 4px;">{{ $profileName }}</h3>
                <p style="font-size:12px;color:var(--color-text-tertiary);margin:0;font-weight:600;">
                    {{ $profileRole }}
                    @if(request()->is('superadmin*'))
                        · <span style="color:{{ $ticket->recipient_type === 'superadmin' ? '#b45309' : '#64748b' }}">{{ $ticket->recipient_type === 'superadmin' ? 'Pesan ke E-TestGo' : 'Pesan ke Organizer' }}</span>
                    @elseif($isDeveloperChat)
                        · <span style="color:#1e40af;">Pesan ke Developer</span>
                    @endif
                </p>
                
                @if($isDeveloperChat)
                <div style="display:flex;justify-content:center;gap:12px;margin-top:16px;">
                    <span style="width:36px;height:36px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;color:#1e40af;border:none;transition:.2s;"><i class="fas fa-code"></i></span>
                    <span style="width:36px;height:36px;border-radius:50%;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);border:1px solid var(--color-border);"><i class="fas fa-headset"></i></span>
                </div>
                @else
                <div style="display:flex;justify-content:center;gap:12px;margin-top:16px;">
                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" style="width:36px;height:36px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#16a34a;border:none;transition:.2s;"><i class="fab fa-whatsapp"></i></a>
                    <a href="javascript:void(0)" style="width:36px;height:36px;border-radius:50%;background:var(--color-surface-soft);display:flex;align-items:center;justify-content:center;color:var(--color-text-secondary);border:1px solid var(--color-border);"><i class="fas fa-info-circle"></i></a>
                </div>
                @endif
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
                @if(!$isDeveloperChat && $ticket->event)
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Event Terkait</div>
                    <div class="profile-detail-value"><i class="fas fa-calendar-alt" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ $ticket->event->name }}</div>
                </div>
                @endif
                @if(!$isDeveloperChat)
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Nomor WhatsApp</div>
                    <div class="profile-detail-value"><i class="fab fa-whatsapp" style="color:#25d366;margin-right:6px;"></i>{{ $ticket->wa_number }}</div>
                </div>
                @endif
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Dibuat Pada</div>
                    <div class="profile-detail-value"><i class="far fa-clock" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ $ticket->created_at->format('d M Y, H:i') }}</div>
                </div>
                @if($isDeveloperChat)
                <div class="profile-detail-item">
                    <div class="profile-detail-label">Pengirim</div>
                    <div class="profile-detail-value"><i class="fas fa-user" style="color:var(--color-text-tertiary);margin-right:6px;"></i>{{ auth()->user()->name }} (Anda)</div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    @else
        {{-- EMPTY STATE --}}
        <div class="chat-main" style="align-items:center;justify-content:center;background:#f8fafc;">
            <div style="text-align:center;opacity:0.5;">
                <i class="fas fa-comments" style="font-size:48px;color:var(--color-text-tertiary);margin-bottom:16px;"></i>
                <h3 style="font-size:18px;font-weight:700;color:var(--color-text-secondary);margin:0;">Belum Ada Pesan</h3>
                <p style="font-size:13px;color:var(--color-text-tertiary);max-width:240px;margin:8px auto 0;">Pesan dari peserta akan muncul di sini.</p>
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

@push('scripts')
<script>
const isMobile = () => window.innerWidth <= 768;

// Lightbox functions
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
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});

// Attachment preview functions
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
    document.querySelectorAll('.chat-main-view').forEach(el => {
        el.style.display = 'none';
        el.classList.remove('mobile-open');
    });
    document.querySelectorAll('.chat-profile-view').forEach(el => el.style.display = 'none');
    
    // Remove active class from sidebar list
    document.querySelectorAll('.chat-list-item').forEach(el => el.classList.remove('active'));
    
    // Show selected
    const mainView = document.getElementById('chat-main-' + id);
    const profileView = document.getElementById('chat-profile-' + id);
    const listItem = document.getElementById('chat-item-' + id);
    
    if(mainView) {
        mainView.style.display = 'flex';
        if(isMobile()) {
            // Slight delay to trigger CSS transition
            requestAnimationFrame(() => mainView.classList.add('mobile-open'));
            const chatContainer = document.querySelector('.chat-container');
            if(chatContainer) {
                chatContainer.classList.add('chat-active');
                if (window.visualViewport) {
                    chatContainer.style.height = (window.visualViewport.height - 64) + 'px';
                    chatContainer.style.bottom = 'auto';
                    window.scrollTo(0, 0);
                }
            }
            const helpWidget = document.getElementById('contact-widget-container');
            if(helpWidget) helpWidget.style.display = 'none';
        }
    }
    if(profileView) profileView.style.display = 'flex';
    if(listItem) listItem.classList.add('active');
    
    // Scroll to bottom
    const msgContainer = document.getElementById('msgs-container-' + id);
    if(msgContainer) {
        setTimeout(() => { msgContainer.scrollTop = msgContainer.scrollHeight; }, 100);
    }
};

window.closeMobileChat = function() {
    // Slide back to sidebar on mobile
    document.querySelectorAll('.chat-main-view').forEach(el => {
        el.classList.remove('mobile-open');
    });
    const chatContainer = document.querySelector('.chat-container');
    if(chatContainer) {
        chatContainer.classList.remove('chat-active');
        chatContainer.style.height = '';
        chatContainer.style.bottom = '';
    }
    const helpWidget = document.getElementById('contact-widget-container');
    if(helpWidget) helpWidget.style.display = 'block';
};

// Initial scroll to bottom for the active chat
document.addEventListener('DOMContentLoaded', function() {
    const activeMsgContainer = document.querySelector('.chat-main-view .chat-messages');
    if(activeMsgContainer) {
        activeMsgContainer.scrollTop = activeMsgContainer.scrollHeight;
    }
    
    // Auto open chat if redirected from reply
    @if(session('open_chat'))
        // Use a short timeout to let the DOM settle, especially on mobile
        setTimeout(() => {
            if(typeof openChat === 'function') {
                openChat({{ session('open_chat') }});
            }
        }, 50);
    @endif
    
    // On mobile, don't show chat panel by default - show list first
    if(isMobile()) {
        document.querySelectorAll('.chat-main-view').forEach(el => {
            el.style.display = 'flex'; // Keep in DOM for absolute positioning
            el.classList.remove('mobile-open'); // But slide off screen
        });
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('delete-dropdown');
        if (dropdown && dropdown.classList.contains('show') && !e.target.closest('#delete-dropdown') && !e.target.closest('[title="Hapus Chat"]')) {
            dropdown.classList.remove('show');
        }
    });

    // Fix iOS/Android keyboard pushing header off screen
    if (window.visualViewport && isMobile()) {
        window.visualViewport.addEventListener('resize', function() {
            const chatContainer = document.querySelector('.chat-container.chat-active');
            if (chatContainer) {
                // Adjust height dynamically based on visual viewport
                // 64px is the topbar-height offset
                chatContainer.style.height = (window.visualViewport.height - 64) + 'px';
                chatContainer.style.bottom = 'auto'; // override CSS bottom: 0
                
                // Keep scrolled to bottom
                const activeMsg = document.querySelector('.chat-main-view.mobile-open .chat-messages');
                if(activeMsg) {
                    activeMsg.scrollTop = activeMsg.scrollHeight;
                }
                
                // Prevent body scroll (iOS push up)
                window.scrollTo(0, 0);
            }
        });
        
        // Reset height on scroll to prevent bouncing
        window.addEventListener('scroll', function() {
            if (document.querySelector('.chat-container.chat-active')) {
                window.scrollTo(0, 0);
            }
        }, {passive: false});
    }
});
</script>
@endpush
@endsection
