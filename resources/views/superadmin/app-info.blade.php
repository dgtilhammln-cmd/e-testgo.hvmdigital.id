@extends('layouts.app')

@section('title', 'Info Update & Versi')
@section('page-title', 'Info Update & Versi Aplikasi')

@section('content')
<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle" style="color:var(--color-primary);"></i> Kelola Informasi Versi & Update</h3>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">
            <i class="fas fa-check-circle" style="margin-right:8px;"></i>{{ session('success') }}
        </div>
    @endif

    <form action="{{ route('superadmin.app-info.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px;">
            <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">
                Versi Aplikasi <span style="color:var(--color-danger)">*</span>
            </label>
            <input type="text" name="app_version" value="{{ old('app_version', $appVersion) }}" class="form-input" required placeholder="Contoh: v1.0.0-Beta" style="max-width:300px;">
            @error('app_version')
                <div style="color:var(--color-danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:24px;">
            <label style="font-size:12px;font-weight:700;color:var(--color-text-secondary);letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:6px;">
                Detail Riwayat Update (Changelog)
            </label>
            <p style="font-size:12px;color:var(--color-text-tertiary);margin-bottom:12px;">Masukkan poin-poin update atau informasi baru (mendukung format HTML ringan atau cukup pakai baris baru).</p>
            <textarea name="app_changelog" class="form-input" rows="8" placeholder="- Perbaikan bug login&#10;- Peningkatan performa ujian&#10;- UI Dashboard diperbarui">{{ old('app_changelog', $appChangelog) }}</textarea>
            @error('app_changelog')
                <div style="color:var(--color-danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="padding:12px 24px;font-size:14px;font-weight:700;">
                <i class="fas fa-save" style="margin-right:8px;"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
