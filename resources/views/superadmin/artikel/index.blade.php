@extends('layouts.app')
@section('title', 'Kelola Artikel')
@section('content')
<div style="max-width:1100px;margin:0 auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
        <div>
            <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;">Kelola Artikel</h1>
            <p style="font-size:.875rem;color:#94A3B8;margin:0;">Buat dan kelola artikel untuk meningkatkan SEO platform.</p>
        </div>
        <a href="{{ route('superadmin.artikel.create') }}" style="display:inline-flex;align-items:center;gap:.5rem;background:var(--color-primary);color:#fff;padding:.7rem 1.25rem;border-radius:12px;font-weight:700;font-size:.875rem;text-decoration:none;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tulis Artikel
        </a>
    </div>

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:1rem 1.25rem;border-radius:12px;margin-bottom:1.5rem;font-size:.9rem;display:flex;align-items:center;gap:.75rem;">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <div style="background:#fff;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.04);border:1px solid #E2E8F0;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
                    <th style="padding:1rem 1.25rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Artikel</th>
                    <th style="padding:1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Kategori</th>
                    <th style="padding:1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Status</th>
                    <th style="padding:1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Views</th>
                    <th style="padding:1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Tanggal</th>
                    <th style="padding:1rem;text-align:center;font-size:.75rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $art)
                <tr style="border-bottom:1px solid #F1F5F9;transition:.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background=''">
                    <td style="padding:1rem 1.25rem;">
                        <div style="display:flex;align-items:center;gap:.875rem;">
                            @if($art->thumbnail)
                            <img src="{{ $art->getThumbnailUrl() }}" style="width:56px;height:40px;object-fit:cover;border-radius:8px;border:1px solid #E2E8F0;flex-shrink:0;">
                            @else
                            <div style="width:56px;height:40px;background:#F1F5F9;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="20" height="20" fill="none" stroke="#CBD5E1" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </div>
                            @endif
                            <div>
                                <div style="font-weight:700;font-size:.875rem;color:#1E293B;line-height:1.3;max-width:280px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $art->title }}</div>
                                <div style="font-size:.75rem;color:#94A3B8;margin-top:2px;">/artikel/{{ $art->slug }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:1rem;">
                        <span style="background:#EFF6FF;color:#3B82F6;padding:.25rem .75rem;border-radius:50px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">{{ $art->getCategoryLabel() }}</span>
                    </td>
                    <td style="padding:1rem;">
                        @if($art->status === 'published')
                        <span style="background:#F0FDF4;color:#16A34A;padding:.3rem .875rem;border-radius:50px;font-size:.75rem;font-weight:700;display:inline-flex;align-items:center;gap:.35rem;">
                            <span style="width:6px;height:6px;background:#16A34A;border-radius:50%;"></span> Published
                        </span>
                        @else
                        <span style="background:#FFF7ED;color:#EA580C;padding:.3rem .875rem;border-radius:50px;font-size:.75rem;font-weight:700;display:inline-flex;align-items:center;gap:.35rem;">
                            <span style="width:6px;height:6px;background:#EA580C;border-radius:50%;"></span> Draft
                        </span>
                        @endif
                    </td>
                    <td style="padding:1rem;font-size:.875rem;color:#64748B;font-weight:600;">{{ number_format($art->views) }}</td>
                    <td style="padding:1rem;font-size:.8rem;color:#94A3B8;">{{ $art->created_at->format('d M Y') }}</td>
                    <td style="padding:1rem;text-align:center;">
                        <div style="display:flex;align-items:center;justify-content:center;gap:.5rem;">
                            <a href="{{ route('superadmin.artikel.edit', $art) }}" style="display:inline-flex;align-items:center;gap:.35rem;background:#F1F5F9;color:#475569;padding:.4rem .875rem;border-radius:8px;font-size:.8rem;font-weight:600;text-decoration:none;transition:.2s;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F1F5F9'">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('superadmin.artikel.destroy', $art) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="display:inline-flex;align-items:center;gap:.35rem;background:#FEF2F2;color:#EF4444;padding:.4rem .875rem;border-radius:8px;font-size:.8rem;font-weight:600;border:none;cursor:pointer;transition:.2s;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:4rem;text-align:center;color:#94A3B8;">
                        <svg width="48" height="48" fill="none" stroke="#CBD5E1" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 1rem;display:block;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <p style="font-weight:600;color:#475569;margin:0 0 .5rem;">Belum ada artikel</p>
                        <p style="font-size:.875rem;margin:0;">Mulai tulis artikel pertama untuk meningkatkan SEO.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($articles->hasPages())
        <div style="padding:1rem 1.25rem;border-top:1px solid #F1F5F9;">{{ $articles->links() }}</div>
        @endif
    </div>
</div>
@endsection
