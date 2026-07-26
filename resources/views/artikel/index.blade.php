@extends('layouts.public')
@section('title', 'Artikel & Berita — E-TestGo')
@section('content')

<style>
/* ═══════════════════════════════════════
   DESIGN TOKENS
═══════════════════════════════════════ */
:root {
    --c-bg:      #ffffff;
    --c-surface: #F8FAFC;
    --c-card:    #ffffff;
    --c-border:  #E2E8F0;
    --c-text:    #0F172A;
    --c-muted:   #64748B;
    --c-accent:  var(--color-primary, #1db349);
    --c-white:   #ffffff;
    --font:      'Montserrat', sans-serif;
    --ease:      cubic-bezier(0.22, 1, 0.36, 1);
}

/* ════ HERO ════ */
.sv-hero-premium {
    position: relative; padding: 8rem 1.5rem 5rem;
    background: var(--c-surface); overflow: hidden;
    border-bottom: 1px solid var(--c-border);
}
.sv-hero-premium::before {
    content:''; position:absolute; top:-150px; right:-100px;
    width:500px; height:500px; border-radius:50%;
    background:radial-gradient(circle,rgba(29,179,73,0.06) 0%,transparent 70%);
    pointer-events:none;
}
.sv-hero-premium::after {
    content:''; position:absolute; bottom:-150px; left:-100px;
    width:600px; height:600px; border-radius:50%;
    background:radial-gradient(circle,rgba(29,179,73,0.04) 0%,transparent 70%);
    pointer-events:none;
}
.sv-hero-inner {
    max-width:1200px; margin:0 auto;
    position:relative; z-index:2; text-align:center;
}
/* Breadcrumb */
.sv-breadcrumb {
    display:flex; align-items:center; justify-content:center;
    gap:0.5rem; font-size:0.75rem; font-weight:500;
    color:var(--c-muted); margin-bottom:2.5rem; font-family:var(--font);
}
.sv-breadcrumb a { color:var(--c-muted); text-decoration:none; transition:color 0.2s; }
.sv-breadcrumb a:hover { color:var(--c-accent); }
.sv-breadcrumb-sep { font-size:0.6rem; color:var(--c-muted); opacity:0.5; }
.sv-breadcrumb-current { color:var(--c-text); font-weight:600; }
/* Label */
.sv-label {
    display:inline-flex; align-items:center; justify-content:center;
    gap:0.5rem; font-size:0.75rem; font-weight:700;
    letter-spacing:0.15em; text-transform:uppercase;
    color:var(--c-muted); margin-bottom:1.25rem; font-family:var(--font);
}
.sv-label::before {
    content:''; display:block; width:5px; height:5px;
    background:var(--c-accent); border-radius:50%;
}
.sv-title {
    font-size:clamp(2rem,4vw,3.5rem); font-weight:800; color:var(--c-text);
    line-height:1.15; letter-spacing:-0.03em; font-family:var(--font);
    margin-bottom:1.5rem; max-width:800px; margin-left:auto; margin-right:auto;
}
.sv-intro {
    margin:0 auto; max-width:650px; font-size:1rem;
    font-weight:400; color:var(--c-muted); line-height:1.7; font-family:var(--font);
}

/* ════ MAIN LAYOUT ════ */
.ar-section {
    max-width:1200px; margin:0 auto;
    padding:4rem 1.5rem 6rem;
    display:grid;
    grid-template-columns: 1fr 320px;
    gap:3rem;
    align-items:start;
}
@media(max-width:900px) {
    .ar-section { grid-template-columns: 1fr; }
}

/* ════ ARTICLE CARDS ════ */
.ar-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
    gap:1.75rem;
}
.ar-card {
    background:var(--c-card);
    border:1.5px solid var(--c-border);
    border-radius:20px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    text-decoration:none !important;
    transition:all 0.35s var(--ease);
}
.ar-card * { text-decoration:none !important; }
.ar-card:hover {
    border-color:var(--c-accent);
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,0.06);
}
.ar-card-img {
    width:100%; aspect-ratio:16/10;
    overflow:hidden; position:relative;
    background:var(--c-surface);
}
.ar-card-img img {
    width:100%; height:100%; object-fit:cover;
    transition:transform 0.55s var(--ease);
    display:block;
}
.ar-card:hover .ar-card-img img { transform:scale(1.07); }
.ar-card-badge {
    position:absolute; top:1rem; left:1rem;
    background:rgba(15,23,42,0.82);
    backdrop-filter:blur(6px);
    color:#fff; font-size:0.65rem; font-weight:700;
    letter-spacing:0.1em; text-transform:uppercase;
    padding:0.3rem 0.75rem; border-radius:50px;
    font-family:var(--font);
    z-index: 2;
}
.ar-card-body {
    padding:1.5rem;
    display:flex; flex-direction:column; flex-grow:1;
}
.ar-card-meta {
    display:flex; align-items:center; gap:0.5rem;
    font-size:0.75rem; color:var(--c-muted);
    font-family:var(--font); margin-bottom:0.75rem;
    flex-wrap:wrap;
}
.ar-card-meta-sep { opacity:0.4; }
.ar-card-title {
    font-size:1.0625rem; font-weight:700; color:var(--c-text);
    line-height:1.4; margin-bottom:0.6rem; font-family:var(--font);
    display:-webkit-box; -webkit-line-clamp:2;
    -webkit-box-orient:vertical; overflow:hidden;
}
.ar-card-excerpt {
    font-size:0.875rem; color:var(--c-muted);
    line-height:1.65; font-family:var(--font);
    display:-webkit-box; -webkit-line-clamp:3;
    -webkit-box-orient:vertical; overflow:hidden;
    flex-grow:1; margin-bottom:1.25rem;
}
</style>

<div class="sv-hero-premium">
    <div class="sv-hero-inner">
        <div class="sv-breadcrumb">
            <a href="/">Beranda</a>
            <span class="sv-breadcrumb-sep">/</span>
            <span class="sv-breadcrumb-current">Artikel</span>
        </div>
        <div class="sv-label">Pusat Informasi</div>
        <h1 class="sv-title">Berita & Artikel Terbaru</h1>
        <p class="sv-intro">Dapatkan informasi terkini seputar ujian, panduan platform, dan tips bermanfaat.</p>
    </div>
</div>

<div class="ar-section">
    <!-- Main Content -->
    <div>
        <div class="ar-grid">
            @forelse($articles as $art)
            <a href="{{ $art->getPublicUrl() }}" class="ar-card">
                <div class="ar-card-img">
                    <div class="ar-card-badge">{{ $art->getCategoryLabel() }}</div>
                    <img src="{{ $art->getThumbnailUrl() }}" alt="{{ $art->title }}">
                </div>
                <div class="ar-card-body">
                    <div class="ar-card-meta">
                        <span><i class="far fa-calendar-alt"></i> {{ $art->published_at->format('d M Y') }}</span>
                        <span class="ar-card-meta-sep">•</span>
                        <span><i class="far fa-eye"></i> {{ number_format($art->views) }}x dibaca</span>
                    </div>
                    <h3 class="ar-card-title">{{ $art->title }}</h3>
                    <p class="ar-card-excerpt">{{ Str::limit(strip_tags($art->excerpt ?? $art->content), 120) }}</p>
                    <div class="ar-card-footer" style="display:flex;align-items:center;color:var(--c-accent);font-weight:700;font-size:0.875rem;">
                        Baca Selengkapnya <i class="fas fa-arrow-right" style="margin-left:0.5rem;"></i>
                    </div>
                </div>
            </a>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:4rem 0;">
                <p style="color:var(--c-muted);">Belum ada artikel saat ini.</p>
            </div>
            @endforelse
        </div>
        
        @if($articles->hasPages())
        <div style="margin-top:3rem;">
            {{ $articles->links() }}
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div style="display:flex;flex-direction:column;gap:2rem;">
        <!-- Search -->
        <div style="background:#fff;border-radius:16px;border:1px solid #E2E8F0;padding:1.5rem;">
            <h4 style="font-weight:700;font-size:1.1rem;margin-bottom:1rem;color:#0F172A;">Pencarian</h4>
            <form action="{{ route('artikel.index') }}" method="GET">
                <div style="position:relative;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari artikel..." style="width:100%;padding:0.75rem 1rem 0.75rem 2.5rem;border-radius:10px;border:1.5px solid #E2E8F0;outline:none;font-family:inherit;font-size:0.9rem;">
                    <i class="fas fa-search" style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#94A3B8;"></i>
                </div>
            </form>
        </div>

        <!-- Categories -->
        <div style="background:#fff;border-radius:16px;border:1px solid #E2E8F0;padding:1.5rem;">
            <h4 style="font-weight:700;font-size:1.1rem;margin-bottom:1rem;color:#0F172A;">Kategori</h4>
            <div style="display:flex;flex-direction:column;gap:0.5rem;">
                <a href="{{ route('artikel.index') }}" style="display:flex;justify-content:space-between;text-decoration:none;color:{{ !request('kategori') ? 'var(--c-accent)' : '#64748B' }};font-weight:500;padding:0.5rem 0;border-bottom:1px solid #F1F5F9;">
                    <span>Semua Kategori</span>
                </a>
                @foreach($categories as $key => $label)
                <a href="{{ route('artikel.index', ['kategori' => $key]) }}" style="display:flex;justify-content:space-between;text-decoration:none;color:{{ request('kategori') == $key ? 'var(--c-accent)' : '#64748B' }};font-weight:500;padding:0.5rem 0;border-bottom:1px solid #F1F5F9;">
                    <span>{{ $label }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
