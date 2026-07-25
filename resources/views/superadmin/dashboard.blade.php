@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Dashboard Super Admin')

@section('content')
<div class="grid grid-3 mb-6">
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\User::where('role', 'organizer')->count() }}</span>
        <span class="stat-label">Total Penyelenggara</span>
        <i class="fas fa-users-cog" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\Event::count() }}</span>
        <span class="stat-label">Total Event Aktif</span>
        <i class="fas fa-calendar-alt" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
    <div class="stat-card">
        <span class="stat-value">{{ \App\Models\User::where('role', 'participant')->count() }}</span>
        <span class="stat-label">Total Peserta</span>
        <i class="fas fa-users" style="position:absolute;top:24px;right:24px;font-size:32px;color:rgba(0,0,0,0.05);z-index:1;"></i>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tools" style="color:var(--color-primary);margin-right:8px;"></i> Quick Actions</h3>
    </div>
    <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <a href="{{ route('superadmin.web-settings.hero') }}" class="btn btn-primary">Edit Teks Hero</a>
        <a href="{{ route('superadmin.web-settings.logos') }}" class="btn btn-default">Kelola Logo</a>
        <a href="{{ route('superadmin.web-settings.footer') }}" class="btn btn-default">Edit Footer</a>
    </div>
</div>
@endsection
