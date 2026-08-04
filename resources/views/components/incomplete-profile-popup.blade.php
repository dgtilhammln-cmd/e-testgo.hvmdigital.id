{{-- Komponen Popup: Profil Organizer Belum Lengkap --}}
@if(auth()->check() && auth()->user()->isOrganizer() && !auth()->user()->isProfileComplete() && !request()->routeIs('organizer.settings.index'))
<div id="incompleteProfilePopup" style="
    display: flex;
    position: fixed;
    inset: 0;
    background: rgba(15,23,42,0.7);
    z-index: 9998;
    align-items: center;
    justify-content: center;
    padding: 20px;
    backdrop-filter: blur(4px);
    animation: fadeInPopup .3s ease;
">
    <div style="
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        max-width: 420px;
        width: 100%;
        box-shadow: 0 24px 48px rgba(0,0,0,0.2);
        animation: slideUpPopup .3s ease;
        position: relative;
    ">
        {{-- Icon --}}
        <div style="width: 72px; height: 72px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #d97706;"></i>
        </div>

        <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; text-align: center; margin: 0 0 0.75rem;">Data Instansi Belum Lengkap</h2>
        <p style="font-size: 0.875rem; color: #64748b; text-align: center; margin: 0 0 1.5rem; line-height: 1.6;">
            Sebelum menggunakan seluruh fitur platform, lengkapi terlebih dahulu data instansi dan penanggung jawab Anda.
        </p>

        {{-- Checklist --}}
        @php
            $u = auth()->user();
            $checks = [
                'Kategori Penyelenggara' => !empty($u->organizer_type),
                'Nama Instansi' => !empty($u->institution_name),
                'Nama Penanggung Jawab' => !empty($u->pic_name),
                'Jabatan PIC' => !empty($u->pic_position),
                'Alamat Instansi' => !empty($u->institution_address),
                'Kota & Provinsi' => !empty($u->institution_city) && !empty($u->institution_province),
            ];
        @endphp
        <div style="background: #f8fafc; border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem;">
            @foreach($checks as $label => $done)
            <div style="display: flex; align-items: center; gap: 10px; padding: 6px 0; {{ !$loop->last ? 'border-bottom: 1px solid #f1f5f9;' : '' }}">
                @if($done)
                    <i class="fas fa-check-circle" style="color: #16a34a; font-size: 0.9rem; flex-shrink: 0;"></i>
                    <span style="font-size: 0.8rem; color: #16a34a; font-weight: 600; text-decoration: line-through; opacity: 0.7;">{{ $label }}</span>
                @else
                    <i class="fas fa-circle" style="color: #e2e8f0; font-size: 0.9rem; flex-shrink: 0;"></i>
                    <span style="font-size: 0.8rem; color: #475569; font-weight: 600;">{{ $label }}</span>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Buttons --}}
        <div style="display: flex; gap: 12px;">
            <button onclick="document.getElementById('incompleteProfilePopup').style.display='none'" style="flex: 1; padding: 10px; border-radius: 12px; background: #f1f5f9; color: #64748b; border: none; font-weight: 700; font-size: 0.875rem; cursor: pointer; transition: .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                Nanti Saja
            </button>
            <a href="{{ route('organizer.settings.index') }}" style="flex: 2; padding: 10px; border-radius: 12px; background: linear-gradient(135deg, #1db349, #a5cf36); color: #fff; border: none; font-weight: 700; font-size: 0.875rem; cursor: pointer; text-align: center; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: .2s;" onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">
                <i class="fas fa-arrow-right"></i> Lengkapi Sekarang
            </a>
        </div>
    </div>
</div>

<style>
@keyframes fadeInPopup { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideUpPopup { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
@endif
