@extends('layouts.app')
@section('title', 'Pengaturan Akun & Web')
@section('content')

<div class="header-container" style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem;">Pengaturan</h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Kelola profil akun dan preferensi peserta event Anda.</p>
</div>

@if(session('success'))
<div style="background: #F0FDF4; border-left: 4px solid #16A34A; padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px;">
    <p style="margin: 0; color: #166534; font-size: 0.875rem; font-weight: 700;">{{ session('success') }}</p>
</div>
@endif

<form action="{{ route('organizer.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        
        {{-- PROFIL --}}
        <div class="card">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">Profil Organizer</h3>
            
            <div class="form-group">
                <label class="form-label">Foto Profil</label>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    @if($user->avatar_path)
                        <img src="{{ $user->getAvatarUrl() }}" alt="Avatar" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-border);">
                    @else
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: #F1F5F9; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #94A3B8;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                    <input type="file" name="avatar" class="form-input" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Organizer / Lembaga <span style="color:#ef4444">*</span></label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email <span style="color:#ef4444">*</span></label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">No. WhatsApp <span style="color:#ef4444">*</span></label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ubah Password (Opsional)</label>
                <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak ingin diubah" autocomplete="new-password">
            </div>
            
            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Konfirmasi password baru" autocomplete="new-password">
            </div>
        </div>

        {{-- SETTING PESERTA --}}
        <div class="card">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">Pengaturan Peserta & Ujian</h3>
            
            <div class="form-group">
                <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fab fa-youtube" style="color: #ef4444; font-size: 1.25rem;"></i>
                    Video Panduan Ujian (YouTube)
                </label>
                <p style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.5rem;">Peserta akan dapat melihat video ini di dashboard mereka sebagai panduan.</p>
                <input type="url" name="youtube_tutorial_url" class="form-input" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_tutorial_url', $user->youtube_tutorial_url) }}">
            </div>

            <div class="form-group" style="margin-top: 1rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_youtube_tutorial_active" value="1" {{ old('is_youtube_tutorial_active', $user->is_youtube_tutorial_active) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem; border-radius: 4px; border: 1px solid var(--color-border);">
                    <span style="font-weight: 600; font-size: 0.875rem;">Aktifkan Video Panduan</span>
                </label>
            </div>

            <div class="form-group" style="margin-top: 0.75rem; background:#fffbeb; border: 1px solid #fde68a; border-radius:10px; padding:12px 14px;">
                <label style="display: flex; align-items: flex-start; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="youtube_tutorial_skippable" value="1" {{ old('youtube_tutorial_skippable', $user->youtube_tutorial_skippable ?? true) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem; border-radius: 4px; border: 1px solid var(--color-border); flex-shrink:0; margin-top:2px;">
                    <div>
                        <span style="font-weight: 700; font-size: 0.875rem; color:#92400e;">Peserta Boleh Skip / Lewati Video</span>
                        <p style="font-size:0.75rem; color:#b45309; margin:4px 0 0;">Jika <b>tidak</b> dicentang, peserta <b>diwajibkan</b> menonton penuh sebelum dapat menutup pop-up.</p>
                    </div>
                </label>
            </div>
            
            <hr style="border: none; border-top: 1px solid var(--color-border); margin: 2rem 0;">

            <div class="form-group">
                <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-id-badge" style="color: var(--color-primary); font-size: 1.25rem;"></i>
                    Wajib Foto Profil Peserta
                </label>
                <p style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.5rem;">Jika diaktifkan, peserta diwajibkan untuk mengunggah foto profil sebelum mereka dapat menekan tombol mulai ujian.</p>
                
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; margin-top: 1rem;">
                    <input type="checkbox" name="require_participant_avatar" value="1" {{ old('require_participant_avatar', $user->require_participant_avatar) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem; border-radius: 4px; border: 1px solid var(--color-border);">
                    <span style="font-weight: 600; font-size: 0.875rem;">Wajibkan Foto Profil Peserta</span>
                </label>
            </div>

            <div style="margin-top: 2.5rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;"><i class="fas fa-save" style="margin-right: 0.5rem;"></i> Simpan Pengaturan</button>
            </div>
        </div>

    </div>
</form>

@endsection
