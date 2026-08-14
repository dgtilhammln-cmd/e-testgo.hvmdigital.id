@extends('layouts.app')
@section('title', 'Pengaturan Akun & Web')
@section('content')

@php
    $user = auth()->user();
    $profileComplete = $user->isProfileComplete();
    $completionFields = [
        'Kategori Penyelenggara' => !empty($user->organizer_type),
        'Nama Penanggung Jawab' => !empty($user->pic_name),
        'Jabatan PIC' => !empty($user->pic_position),
        'Alamat Instansi' => !empty($user->institution_address),
        'Kota / Kabupaten' => !empty($user->institution_city),
        'Provinsi' => !empty($user->institution_province),
    ];
    $completedCount = count(array_filter($completionFields));
    $totalCount = count($completionFields);
    $progressPct = round(($completedCount / $totalCount) * 100);
@endphp

<div class="header-container" style="margin-bottom: 1.5rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--color-text); margin: 0 0 0.5rem;">Pengaturan</h1>
    <p style="color: var(--color-text-tertiary); font-size: 0.875rem; margin: 0;">Kelola profil akun, data instansi, dan preferensi ujian Anda.</p>
</div>

{{-- Progress Bar Kelengkapan Profil --}}
@if(!$profileComplete)
<div style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1px solid #fde68a; border-radius: 16px; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 220px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
            <span style="font-size: 0.875rem; font-weight: 700; color: #92400e;"><i class="fas fa-exclamation-triangle" style="margin-right: 6px;"></i>Profil Belum Lengkap</span>
            <span style="font-size: 0.875rem; font-weight: 800; color: #92400e;">{{ $completedCount }}/{{ $totalCount }}</span>
        </div>
        <div style="background: #fde68a; border-radius: 100px; height: 8px; overflow: hidden;">
            <div style="background: linear-gradient(90deg, #f59e0b, #d97706); height: 100%; width: {{ $progressPct }}%; border-radius: 100px; transition: width .5s;"></div>
        </div>
        <p style="font-size: 0.75rem; color: #b45309; margin: 6px 0 0;">Lengkapi data instansi Anda agar bisa menggunakan semua fitur platform.</p>
    </div>
    <div style="flex-shrink: 0;">
        <button type="button" onclick="switchTab('instansi')" style="background: #d97706; color: #fff; padding: 8px 18px; border-radius: 10px; font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-arrow-down"></i> Isi Sekarang
        </button>
    </div>
</div>
@else
<div style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1px solid #bbf7d0; border-radius: 16px; padding: 1rem 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px;">
    <i class="fas fa-check-circle" style="color: #16a34a; font-size: 1.5rem;"></i>
    <div>
        <span style="font-size: 0.875rem; font-weight: 700; color: #166534;">Profil Lengkap!</span>
        <p style="font-size: 0.75rem; color: #15803d; margin: 2px 0 0;">Semua data instansi sudah terisi. Platform siap digunakan sepenuhnya.</p>
    </div>
</div>
@endif

<style>
    .settings-tabs {
        background: #f1f5f9; /* Light gray background */
        border-radius: 12px;
        padding: 6px;
        display: flex;
        gap: 6px;
        overflow-x: auto;
        margin-bottom: 1.5rem;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        border: 1px solid #e2e8f0;
    }
    .settings-tabs::-webkit-scrollbar {
        display: none;
    }
    .tab-btn {
        background: transparent;
        border: none;
        color: #64748b;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.875rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        white-space: nowrap;
        font-family: inherit;
    }
    .tab-btn:hover {
        color: #0f172a;
        background: rgba(0,0,0,0.03);
    }
    .tab-btn.active {
        background: #ffffff;
        color: var(--color-primary); /* Green accent */
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .tab-btn i {
        font-size: 1.1rem;
    }
    
    .tab-content {
        display: none;
        animation: fadeIn 0.3s ease;
    }
    .tab-content.active {
        display: block;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Full width card */
    .tab-card {
        background: #fff;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.04);
        border: 1px solid var(--color-border);
        width: 100%; /* Full width */
    }
    .tab-card h3 {
        font-size: 1.25rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--color-border);
        padding-bottom: 1rem;
        display: flex;
        align-items: center;
        color: var(--color-text);
        font-family: inherit;
    }
    .tab-card h3 i {
        color: var(--color-primary);
        margin-right: 10px;
        font-size: 1.5rem;
    }
    
    .settings-info-box {
        background: #eff6ff; 
        border: 1px solid #bfdbfe; 
        color: #1e3a8a; 
        padding: 12px 16px; 
        border-radius: 12px; 
        margin-bottom: 16px; 
        font-size: 13px; 
        display: flex; 
        gap: 12px; 
        align-items: center;
    }
    .settings-info-box i { font-size: 16px; color: #3b82f6; }
    
    .btn-submit-settings { 
        width: 100%; 
        padding: 1rem; 
        font-size: 1.1rem; 
        border-radius: 14px; 
        box-shadow: 0 8px 24px rgba(29, 179, 73, 0.25); 
    }
    
    @media(max-width: 768px) {
        .btn-submit-settings { 
            padding: 12px 16px; 
            font-size: 14px; 
            border-radius: 12px; 
            box-shadow: 0 4px 12px rgba(29, 179, 73, 0.2); 
        }
        .settings-info-box {
            font-size: 12px;
            padding: 10px 14px;
        }
    }
</style>

<div class="settings-container">
    @if($errors->any())
        <div style="background: #FEF2F2; border: 1px solid #F87171; color: #B91C1C; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
            <div style="font-weight: 700; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <i class="fas fa-exclamation-circle"></i> Mohon periksa kembali form Anda:
            </div>
            <ul style="margin: 0; padding-left: 20px; font-size: 0.9rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABS NAVIGATION --}}
    <div class="settings-tabs">
        <button type="button" class="tab-btn active" onclick="switchTab('profil')" id="btn-tab-profil">
            <i class="fas fa-user-circle"></i> Profil Akun
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('instansi')" id="btn-tab-instansi">
            <i class="fas fa-building"></i> Data Instansi
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('pengaturan')" id="btn-tab-pengaturan">
            <i class="fas fa-cog"></i> Pengaturan Ujian
        </button>
    </div>

    <form action="{{ route('organizer.settings.update') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        {{-- TAB CONTENT: PROFIL AKUN --}}
        <div id="tab-profil" class="tab-content active">
            <div class="tab-card">
                <h3><i class="fas fa-user-circle"></i> Profil Akun</h3>

                <div class="form-group">
                    <label class="form-label">Foto Profil</label>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        @if($user->avatar_path)
                            <img src="{{ $user->getAvatarUrl() }}" alt="Avatar" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-border);">
                        @else
                            <div style="width: 70px; height: 70px; border-radius: 50%; background: #F1F5F9; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 700; color: #94A3B8;">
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

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Email <span style="color:#ef4444">*</span></label>
                        <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. WhatsApp <span style="color:#ef4444">*</span></label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Ubah Password (Opsional)</label>
                        <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Konfirmasi password baru" autocomplete="new-password">
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB CONTENT: DATA INSTANSI --}}
        <div id="tab-instansi" class="tab-content">
            <div class="tab-card">
                <h3><i class="fas fa-building"></i> Data Instansi & Penanggung Jawab</h3>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: -0.75rem; margin-bottom: 1.5rem;">Data ini wajib diisi dan digunakan sebagai identitas resmi penyelenggara di platform.</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Nama Instansi / Lembaga <span style="color:#ef4444">*</span></label>
                        <input type="text" name="institution_name" class="form-input" placeholder="Contoh: SMA Negeri 1 Surabaya" value="{{ old('institution_name', $user->institution_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori Penyelenggara <span style="color:#ef4444">*</span></label>
                        <div class="custom-select-wrapper" style="position: relative;">
                            <input type="hidden" name="organizer_type" id="organizer_type_input" value="{{ old('organizer_type', $user->organizer_type) }}" required>
                            
                            <div class="form-input" id="custom_select_trigger" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; font-weight: 600;">
                                <div id="custom_select_selected" style="display: flex; align-items: center; gap: 8px;">
                                    <span style="color: #94a3b8;">-- Pilih Kategori --</span>
                                </div>
                                <i class="fas fa-chevron-down" style="font-size: 12px; color: #64748b;"></i>
                            </div>
                        
                            <div id="custom_select_options" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-top: 4px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 50; max-height: 250px; overflow-y: auto;">
                                <!-- Options rendered by JS -->
                            </div>
                        </div>
                        
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const categories = [
                                { value: '', label: '-- Pilih Kategori --', icon: '' },
                                { value: 'guru', label: 'Guru / Dosen', icon: 'fas fa-chalkboard-teacher' },
                                { value: 'sekolah', label: 'Sekolah / Madrasah', icon: 'fas fa-school' },
                                { value: 'perguruan_tinggi', label: 'Perguruan Tinggi', icon: 'fas fa-graduation-cap' },
                                { value: 'lembaga', label: 'Lembaga Pendidikan', icon: 'fas fa-university' },
                                { value: 'komunitas', label: 'Komunitas / Organisasi', icon: 'fas fa-users' },
                                { value: 'perusahaan', label: 'Perusahaan / Korporat', icon: 'fas fa-building' }
                            ];
                        
                            const input = document.getElementById('organizer_type_input');
                            const trigger = document.getElementById('custom_select_trigger');
                            const selectedContainer = document.getElementById('custom_select_selected');
                            const optionsContainer = document.getElementById('custom_select_options');
                            
                            const renderSelected = (val) => {
                                const cat = categories.find(c => c.value === val) || categories[0];
                                if (cat.value === '') {
                                    selectedContainer.innerHTML = `<span style="color: #94a3b8;">${cat.label}</span>`;
                                } else {
                                    selectedContainer.innerHTML = `<div style="display:flex;align-items:center;justify-content:center;width:24px;height:24px;background:#f0fdf4;color:#16a34a;border-radius:6px;flex-shrink:0;"><i class="${cat.icon}" style="font-size:11px;"></i></div> <span>${cat.label}</span>`;
                                }
                            };
                        
                            categories.forEach(cat => {
                                const div = document.createElement('div');
                                div.style.cssText = "padding: 10px 14px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 13px; transition: background 0.2s; border-bottom: 1px solid #f1f5f9;";
                                div.onmouseover = () => div.style.background = "#f8fafc";
                                div.onmouseout = () => div.style.background = "transparent";
                                
                                if (cat.value === '') {
                                    div.innerHTML = `<span style="color: #94a3b8;">${cat.label}</span>`;
                                } else {
                                    div.innerHTML = `<div style="display:flex;align-items:center;justify-content:center;width:24px;height:24px;background:#f1f5f9;color:#64748b;border-radius:6px;flex-shrink:0;"><i class="${cat.icon}" style="font-size:11px;"></i></div> <span>${cat.label}</span>`;
                                }
                        
                                div.onclick = () => {
                                    input.value = cat.value;
                                    renderSelected(cat.value);
                                    optionsContainer.style.display = 'none';
                                };
                                optionsContainer.appendChild(div);
                            });
                        
                            renderSelected(input.value);
                        
                            trigger.onclick = (e) => {
                                e.stopPropagation();
                                optionsContainer.style.display = optionsContainer.style.display === 'none' ? 'block' : 'none';
                            };
                        
                            document.addEventListener('click', (e) => {
                                if (!trigger.contains(e.target) && !optionsContainer.contains(e.target)) {
                                    optionsContainer.style.display = 'none';
                                }
                            });
                        });
                        </script>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Nama Penanggung Jawab <span style="color:#ef4444">*</span></label>
                        <input type="text" name="pic_name" class="form-input" placeholder="Nama lengkap PIC" value="{{ old('pic_name', $user->pic_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jabatan PIC <span style="color:#ef4444">*</span></label>
                        <input type="text" name="pic_position" class="form-input" placeholder="Contoh: Kepala Sekolah" value="{{ old('pic_position', $user->pic_position) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap Instansi <span style="color:#ef4444">*</span></label>
                    <textarea name="institution_address" class="form-input" rows="3" placeholder="Jl. Contoh No. 1, Kelurahan, Kecamatan" required style="resize: vertical; min-height: 80px;">{{ old('institution_address', $user->institution_address) }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Kota / Kabupaten <span style="color:#ef4444">*</span></label>
                        <input type="text" name="institution_city" class="form-input" placeholder="Contoh: Surabaya" value="{{ old('institution_city', $user->institution_city) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Provinsi <span style="color:#ef4444">*</span></label>
                        <input type="text" name="institution_province" class="form-input" placeholder="Contoh: Jawa Timur" value="{{ old('institution_province', $user->institution_province) }}" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB CONTENT: PENGATURAN UJIAN --}}
        <div id="tab-pengaturan" class="tab-content">
            <div class="tab-card">
                <h3><i class="fas fa-cog"></i> Pengaturan Peserta & Ujian</h3>
                
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fab fa-youtube" style="color: #ef4444; font-size: 1.25rem;"></i>
                        Video Panduan Ujian (YouTube)
                    </label>
                    <p style="font-size: 0.85rem; color: #64748B; margin-bottom: 0.5rem;">Peserta akan melihat video ini di dashboard sebagai panduan sebelum ujian.</p>
                    <input type="url" name="youtube_tutorial_url" class="form-input" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_tutorial_url', $user->youtube_tutorial_url) }}">
                </div>

                <div class="form-group" style="margin-top: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" name="is_youtube_tutorial_active" value="1" {{ old('is_youtube_tutorial_active', $user->is_youtube_tutorial_active) ? 'checked' : '' }} style="width: 1.5rem; height: 1.5rem; border-radius: 6px; border: 1px solid var(--color-border); accent-color: var(--color-primary);">
                        <span style="font-weight: 700; font-size: 1rem;">Aktifkan Video Panduan</span>
                    </label>
                </div>

                <div class="form-group" style="margin-top: 1rem; background:#fffbeb; border: 1px solid #fde68a; border-radius:12px; padding:16px;">
                    <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" name="youtube_tutorial_must_watch" value="1" {{ old('youtube_tutorial_must_watch', !($user->youtube_tutorial_skippable ?? true)) ? 'checked' : '' }} style="width: 1.5rem; height: 1.5rem; border-radius: 6px; border: 1px solid var(--color-border); flex-shrink:0; margin-top:2px; accent-color: #d97706;">
                        <div>
                            <span style="font-weight: 800; font-size: 1rem; color:#92400e;">Wajib Tonton Panduan (Tidak Bisa Di-Skip)</span>
                            <p style="font-size:0.85rem; color:#b45309; margin:4px 0 0;">Jika <b>dicentang</b>, peserta <b>diwajibkan</b> menonton video selama 60 detik sebelum dapat menutup pop-up.</p>
                        </div>
                    </label>
                </div>

                <hr style="border: none; border-top: 1px solid var(--color-border); margin: 2rem 0;">

                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-camera" style="color: var(--color-primary); font-size: 1.25rem;"></i>
                        Wajib Foto Profil Peserta
                    </label>
                    <p style="font-size: 0.85rem; color: #64748B; margin-bottom: 0.5rem;">Jika diaktifkan, peserta harus unggah foto sebelum bisa memulai ujian.</p>
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; margin-top: 1rem;">
                        <input type="checkbox" name="require_participant_avatar" value="1" {{ old('require_participant_avatar', $user->require_participant_avatar) ? 'checked' : '' }} style="width: 1.5rem; height: 1.5rem; border-radius: 6px; border: 1px solid var(--color-border); accent-color: var(--color-primary);">
                        <span style="font-weight: 700; font-size: 1rem;">Wajibkan Foto Profil Peserta</span>
                    </label>
                </div>

                <hr style="border: none; border-top: 1px solid var(--color-border); margin: 2rem 0;">

                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-image" style="color: var(--color-primary); font-size: 1.25rem;"></i>
                        Background ID Card Peserta (Opsional)
                    </label>
                    <p style="font-size: 0.85rem; color: #64748B; margin-bottom: 1rem;">Gambar untuk background ID Card peserta (otomatis dikonversi ke WebP).</p>
                    
                    @if($user->id_card_bg_path)
                        <div style="margin-bottom: 1rem; background: #f8fafc; padding: 1rem; border-radius: 12px; border: 1px solid #e2e8f0; display: inline-block;">
                            <img src="{{ asset('storage/' . $user->id_card_bg_path) }}" alt="ID Card Background" style="max-height: 180px; border-radius: 8px; border: 1px solid var(--color-border); object-fit: cover; margin-bottom: 12px; display: block;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; background: #fee2e2; padding: 8px 12px; border-radius: 8px; color: #ef4444; font-weight: 700; font-size: 0.85rem; width: fit-content; transition: 0.2s;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                                <input type="checkbox" name="remove_id_card_bg" value="1" style="width: 1.2rem; height: 1.2rem; accent-color: #ef4444;">
                                <i class="fas fa-trash"></i> Hapus Background Ini
                            </label>
                        </div>
                    @endif
                    <input type="file" name="id_card_bg" class="form-input" accept="image/*">
                </div>
            </div>
        </div>

        {{-- GLOBAL SUBMIT BUTTON --}}
        <div style="margin-top: 2rem; width: 100%;">
            <div class="settings-info-box">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Penting:</strong> Pastikan Anda telah mengisi <strong>seluruh form yang wajib</strong> di semua tab (Profil & Data Instansi) sebelum menekan tombol simpan ini. Anda dapat menyimpannya belakangan sekaligus.
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-submit-settings">
                <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Simpan Semua Pengaturan
            </button>
        </div>
    </form>
</div>

<script>
    function switchTab(tabId) {
        // Hide all contents
        document.querySelectorAll('.tab-content').forEach(el => {
            el.classList.remove('active');
        });
        
        // Deactivate all buttons
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('active');
        });
        
        // Activate selected tab content
        document.getElementById('tab-' + tabId).classList.add('active');
        
        // Activate selected tab button
        document.getElementById('btn-tab-' + tabId).classList.add('active');
    }

    // Read URL hash on load to open specific tab (e.g. #data-instansi -> switchTab('instansi'))
    window.addEventListener('DOMContentLoaded', () => {
        if(window.location.hash === '#data-instansi') {
            switchTab('instansi');
        }

        // Fix form submit not working due to HTML5 validation in hidden tabs
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('invalid', function(e) {
                const tabContent = e.target.closest('.tab-content');
                if (tabContent) {
                    const tabId = tabContent.id.replace('tab-', '');
                    switchTab(tabId);
                }
            }, true);
        }
    });
</script>

@endsection
