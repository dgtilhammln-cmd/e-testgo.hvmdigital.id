@extends('layouts.public')
@section('title', $article->getSeoTitle())

@push('styles')
<style>
.sv-hero-premium { position: relative; padding: 8rem 1.5rem 6rem; background: #F8FAFC; overflow: hidden; border-bottom: 1px solid #E2E8F0; }
.sv-hero-premium::before { content:''; position:absolute; top:-150px; right:-100px; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(29,179,73,0.06) 0%,transparent 70%); pointer-events:none; }
.sv-breadcrumb { display:flex; align-items:center; justify-content:center; gap:0.5rem; font-size:0.75rem; font-weight:500; color:#64748B; margin-bottom:2rem; font-family:'Montserrat', sans-serif; }
.sv-breadcrumb a { color:#64748B; text-decoration:none; transition:color 0.2s; }
.sv-breadcrumb a:hover { color:#1db349; }
.sv-breadcrumb-sep { font-size:0.6rem; color:#64748B; opacity:0.5; }
.sv-breadcrumb-current { color:#0F172A; font-weight:600; }

.art-header { text-align:center; max-width:800px; margin:0 auto; position:relative; z-index:2; }
.art-badge { display:inline-block; background:#EFF6FF; color:#3B82F6; padding:0.4rem 1rem; border-radius:50px; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:1.5rem; }
.art-title { font-size:clamp(2rem,4vw,3rem); font-weight:800; color:#0F172A; line-height:1.2; margin-bottom:1.5rem; font-family:'Montserrat', sans-serif; letter-spacing:-0.03em; }
.art-meta { display:flex; align-items:center; justify-content:center; gap:1.5rem; color:#64748B; font-size:0.9rem; flex-wrap:wrap; font-family:'Montserrat', sans-serif; }

.art-container { max-width:900px; margin:0 auto; padding:0 1.5rem 6rem; }
.art-thumb { width:100%; border-radius:24px; overflow:hidden; margin-top:-4rem; position:relative; z-index:5; box-shadow:0 20px 40px rgba(0,0,0,0.08); aspect-ratio:21/9; margin-bottom:4rem; }
.art-thumb img { width:100%; height:100%; object-fit:cover; display:block; }

.art-content { font-size:1.1rem; line-height:1.8; color:#334155; font-family:'Montserrat', sans-serif; }
.art-content h2 { font-size:1.8rem; margin:2.5rem 0 1rem; color:#0F172A; font-weight:700; }
.art-content h3 { font-size:1.4rem; margin:2rem 0 1rem; color:#0F172A; font-weight:700; }
.art-content p { margin-bottom:1.5rem; }
.art-content ul, .art-content ol { margin-bottom:1.5rem; padding-left:1.5rem; }
.art-content li { margin-bottom:0.5rem; }
.art-content img { max-width:100%; border-radius:12px; height:auto; margin:2rem auto; display:block; }
.art-content blockquote { border-left:4px solid #1db349; background:#F8FAFC; padding:1.5rem; margin:2rem 0; font-style:italic; border-radius:0 12px 12px 0; }
</style>
@endpush

@push('meta')
    <meta name="description" content="{{ $article->getSeoDescription() }}">
    <link rel="canonical" href="{{ $article->getPublicUrl() }}">
    <meta property="og:title" content="{{ $article->getSeoTitle() }}">
    <meta property="og:description" content="{{ $article->getSeoDescription() }}">
    <meta property="og:image" content="{{ $article->getThumbnailUrl() }}">
    <meta property="og:url" content="{{ $article->getPublicUrl() }}">
    <meta property="og:type" content="article">
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "headline": "{{ $article->title }}",
      "image": "{{ $article->getThumbnailUrl() }}",
      "author": {
        "@type": "Organization",
        "name": "E-TestGo"
      },
      "publisher": {
        "@type": "Organization",
        "name": "E-TestGo",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ asset('images/logo.png') }}"
        }
      },
      "datePublished": "{{ $article->published_at->toIso8601String() }}",
      "dateModified": "{{ $article->updated_at->toIso8601String() }}"
    }
    </script>
@endpush

@section('content')
<div class="sv-hero-premium">
    <div class="art-header">
        <div class="sv-breadcrumb">
            <a href="/">Beranda</a>
            <span class="sv-breadcrumb-sep">/</span>
            <a href="{{ route('artikel.index') }}">Artikel</a>
            <span class="sv-breadcrumb-sep">/</span>
            <span class="sv-breadcrumb-current">{{ Str::limit($article->title, 30) }}</span>
        </div>
        <div class="art-badge">{{ $article->getCategoryLabel() }}</div>
        <h1 class="art-title">{{ $article->title }}</h1>
        <div class="art-meta">
            <span><i class="far fa-calendar-alt"></i> {{ $article->published_at->format('d M Y') }}</span>
            <span><i class="far fa-user"></i> {{ $article->author->name ?? 'Admin E-TestGo' }}</span>
            <span><i class="far fa-eye"></i> {{ number_format($article->views) }}x dibaca</span>
        </div>
    </div>
</div>

<div class="art-container">
    <div class="art-thumb">
        <img src="{{ $article->getThumbnailUrl() }}" alt="{{ $article->title }}">
    </div>

    <div class="art-content">
        {!! $article->content !!}
    </div>
</div>
@endsection
