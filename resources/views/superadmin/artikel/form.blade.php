@extends('layouts.app')
@section('title', isset($artikel) ? 'Edit Artikel' : 'Tulis Artikel Baru')
@section('content')
@php $a = $artikel ?? null; @endphp

<style>
.premium-card { background:#fff; border-radius:16px; box-shadow:0 4px 12px rgba(0,0,0,0.04); border:1px solid #E2E8F0; padding:1.25rem 1.5rem; margin-bottom:1.5rem; }
.premium-card-header { font-size:0.85rem; font-weight:700; color:#1E293B; text-transform:uppercase; letter-spacing:0.05em; margin:0 0 1.25rem; padding-bottom:0.75rem; border-bottom:1px solid #F1F5F9; }
.form-group { margin-bottom:1.25rem; }
.form-label { display:block; font-size:0.8rem; font-weight:600; color:#475569; margin-bottom:0.5rem; }
.form-label span.req { color:#EF4444; }
.form-label span.hint { font-weight:400; color:#94A3B8; font-size:0.75rem; margin-left:0.25rem; }
.form-input,.form-select,.form-textarea { width:100%; border:1.5px solid #E2E8F0; border-radius:10px; padding:0.75rem 1rem; font-size:0.9rem; color:#1E293B; background:#F8FAFC; transition:all 0.2s; outline:none; font-family:inherit; }
.form-input:focus,.form-select:focus,.form-textarea:focus { border-color:var(--color-primary); background:#fff; box-shadow:0 0 0 4px rgba(29,179,73,0.1); }
.form-textarea { resize:vertical; min-height:80px; }
.char-count { font-size:0.75rem; color:#94A3B8; margin-top:0.35rem; text-align:right; }
.editor-toolbar { background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px 12px 0 0; border-bottom:none; padding:0.75rem; display:flex; flex-wrap:wrap; gap:0.35rem; }
.editor-btn { padding:0.35rem 0.6rem; background:#fff; border:1px solid #E2E8F0; color:#475569; border-radius:6px; cursor:pointer; font-size:0.8rem; font-weight:600; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.35rem; }
.editor-btn:hover { background:#F1F5F9; color:#1E293B; }
.editor-btn.active { background:var(--color-primary); color:#fff; }
.editor-divider { width:1px; background:#E2E8F0; margin:0 0.25rem; }
.editor-area { border:1.5px solid #E2E8F0; border-radius:0 0 12px 12px; min-height:420px; padding:1.5rem; font-size:1rem; line-height:1.8; color:#1E293B; background:#fff; outline:none; }
.editor-area:focus { border-color:var(--color-primary); }
.img-preview { width:100%; aspect-ratio:16/9; object-fit:cover; border-radius:8px; margin-bottom:0.75rem; border:1px solid #E2E8F0; }
.btn-primary-art { background:var(--color-primary); color:#fff; border:none; padding:0.875rem 1.5rem; border-radius:12px; font-weight:700; font-size:0.9rem; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.5rem; transition:all 0.2s; width:100%; }
.btn-primary-art:hover { filter:brightness(1.1); transform:translateY(-2px); }
.btn-outline-art { background:#fff; color:#64748B; border:1.5px solid #E2E8F0; padding:0.875rem 1.5rem; border-radius:12px; font-weight:600; font-size:0.9rem; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.5rem; transition:all 0.2s; width:100%; text-decoration:none; }
.btn-outline-art:hover { background:#F8FAFC; color:#1E293B; }
.slug-prefix { font-size:.85rem; color:#94A3B8; white-space:nowrap; padding: 0.75rem 0 0.75rem 1rem; }
.slug-row { display:flex; align-items:center; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:10px; overflow:hidden; }
.slug-row input { border:none !important; background:transparent !important; box-shadow:none !important; border-radius:0 !important; }
</style>

<div style="max-width:1080px; margin:0 auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
        <div>
            <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">{{ $a ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h1>
            <p style="font-size:.875rem;color:#94A3B8;margin:0;">Lengkapi form di bawah ini untuk mempublikasikan konten baru.</p>
        </div>
        <a href="{{ route('superadmin.artikel.index') }}" class="btn-outline-art" style="width:auto;padding:.5rem 1rem;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> Kembali
        </a>
    </div>

    <form method="POST" action="{{ $a ? route('superadmin.artikel.update', $a) : route('superadmin.artikel.store') }}" enctype="multipart/form-data" id="article-form">
    @csrf @if($a) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:1.5rem;align-items:start;">

        {{-- LEFT --}}
        <div>
            <div class="premium-card">
                <h3 class="premium-card-header">Konten Utama</h3>
                <div class="form-group">
                    <label class="form-label">Judul Artikel <span class="req">*</span></label>
                    <input type="text" name="title" id="art-title" value="{{ old('title', $a?->title) }}" class="form-input" required oninput="autoSlug()" placeholder="Judul artikel yang menarik...">
                </div>
                <div class="form-group">
                    <label class="form-label">Slug (URL) <span class="hint">Otomatis dari judul.</span></label>
                    <div class="slug-row">
                        <span class="slug-prefix">/artikel/</span>
                        <input type="text" name="slug" id="art-slug" value="{{ old('slug', $a?->slug) }}" class="form-input" placeholder="judul-artikel-seo">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Ringkasan / Excerpt <span class="hint">Tampil di card & Google.</span></label>
                    <textarea name="excerpt" class="form-textarea" rows="3" placeholder="Ringkasan singkat artikel ini..." oninput="countChars(this,'ec',160)">{{ old('excerpt', $a?->excerpt) }}</textarea>
                    <div class="char-count"><span id="ec">0</span>/160</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Artikel <span class="req">*</span></label>
                    <div class="editor-toolbar" id="editor-toolbar">
                        <button type="button" class="editor-btn" onclick="execCmd('bold')" title="Bold"><b>B</b></button>
                        <button type="button" class="editor-btn" onclick="execCmd('italic')" title="Italic"><i>I</i></button>
                        <button type="button" class="editor-btn" onclick="execCmd('underline')" title="Underline"><u>U</u></button>
                        <div class="editor-divider"></div>
                        <button type="button" class="editor-btn" onclick="execCmd('insertUnorderedList')">• List</button>
                        <button type="button" class="editor-btn" onclick="execCmd('insertOrderedList')">1. List</button>
                        <div class="editor-divider"></div>
                        <button type="button" class="editor-btn" onclick="formatBlock('h2')">H2</button>
                        <button type="button" class="editor-btn" onclick="formatBlock('h3')">H3</button>
                        <button type="button" class="editor-btn" onclick="formatBlock('p')">¶ Para</button>
                        <div class="editor-divider"></div>
                        <button type="button" class="editor-btn" onclick="insertLink()">🔗 Link</button>
                        <button type="button" class="editor-btn" onclick="execCmd('removeFormat')">✖ Clear</button>
                    </div>
                    <div class="editor-area" id="editor-area" contenteditable="true">{!! old('content', $a?->content) !!}</div>
                    <input type="hidden" name="content" id="content-input">
                </div>
            </div>

            <div class="premium-card">
                <h3 class="premium-card-header">SEO & Meta</h3>
                <div class="form-group">
                    <label class="form-label">Meta Title <span class="hint">Maks 60 karakter (kosongkan = judul artikel).</span></label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $a?->meta_title) }}" class="form-input" placeholder="Judul untuk Google..." oninput="countChars(this,'mt',60)">
                    <div class="char-count"><span id="mt">0</span>/60</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Meta Description <span class="hint">Maks 160 karakter.</span></label>
                    <textarea name="meta_description" class="form-textarea" rows="2" placeholder="Deskripsi singkat untuk Google..." oninput="countChars(this,'md',160)">{{ old('meta_description', $a?->meta_description) }}</textarea>
                    <div class="char-count"><span id="md">0</span>/160</div>
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div>
            <div class="premium-card">
                <h3 class="premium-card-header">Publikasi</h3>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ old('status', $a?->status) == 'draft' ? 'selected' : '' }}>📝 Draft</option>
                        <option value="published" {{ old('status', $a?->status) == 'published' ? 'selected' : '' }}>🚀 Publish</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select">
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category', $a?->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary-art">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    {{ $a ? 'Simpan Perubahan' : 'Publikasikan Artikel' }}
                </button>
                @if($a)
                <div style="margin-top:0.75rem;">
                    <a href="{{ $a->getPublicUrl() }}" target="_blank" class="btn-outline-art">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Lihat Artikel
                    </a>
                </div>
                @endif
            </div>

            <div class="premium-card">
                <h3 class="premium-card-header">Thumbnail</h3>
                @if($a?->thumbnail)
                <img src="{{ $a->getThumbnailUrl() }}" class="img-preview" id="thumb-preview">
                @else
                <img src="" class="img-preview" id="thumb-preview" style="display:none;">
                @endif
                <div class="form-group">
                    <label class="form-label">Upload Gambar <span class="hint">JPG/PNG, maks 2MB. Rasio 16:9.</span></label>
                    <input type="file" name="thumbnail" class="form-input" accept="image/*" onchange="previewImg(this)" style="padding:0.5rem;">
                </div>
            </div>
        </div>
    </div>
    </form>
</div>

<script>
function autoSlug() {
    const t = document.getElementById('art-title').value;
    document.getElementById('art-slug').value = t.toLowerCase()
        .replace(/[^a-z0-9\s-]/g,'').trim().replace(/\s+/g,'-').replace(/-+/g,'-');
}
function execCmd(cmd) { document.execCommand(cmd, false, null); document.getElementById('editor-area').focus(); }
function formatBlock(tag) { document.execCommand('formatBlock', false, tag); document.getElementById('editor-area').focus(); }
function insertLink() {
    const url = prompt('Masukkan URL:');
    if (url) { document.execCommand('createLink', false, url); }
}
function countChars(el, spanId, max) {
    const len = el.value.length;
    document.getElementById(spanId).textContent = len;
    document.getElementById(spanId).style.color = len > max ? '#EF4444' : '#94A3B8';
}
function previewImg(input) {
    const preview = document.getElementById('thumb-preview');
    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    }
}
// Sync contenteditable to hidden input before submit
document.getElementById('article-form').addEventListener('submit', function() {
    document.getElementById('content-input').value = document.getElementById('editor-area').innerHTML;
});
// Init char counters
document.querySelectorAll('textarea[oninput]').forEach(el => el.dispatchEvent(new Event('input')));
</script>
@endsection
