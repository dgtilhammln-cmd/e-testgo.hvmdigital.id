<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('author')->orderByDesc('created_at')->paginate(15);
        return view('superadmin.artikel.index', compact('articles'));
    }

    public function create()
    {
        $categories = Article::categories();
        $artikel = null;
        return view('superadmin.artikel.form', compact('categories', 'artikel'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255',
            'category'         => 'required|string',
            'excerpt'          => 'nullable|string',
            'content'          => 'required|string',
            'thumbnail'        => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'status'           => 'required|in:draft,published',
        ]);

        $v['user_id'] = auth()->id();
        $v['slug'] = Article::generateSlug($v['slug'] ?? $v['title']);

        if ($v['status'] === 'published') {
            $v['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $v['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create($v);
        return redirect()->route('superadmin.artikel.index')->with('success', 'Artikel berhasil dipublikasikan!');
    }

    public function edit(Article $artikel)
    {
        $categories = Article::categories();
        return view('superadmin.artikel.form', compact('artikel', 'categories'));
    }

    public function update(Request $request, Article $artikel)
    {
        $v = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255',
            'category'         => 'required|string',
            'excerpt'          => 'nullable|string',
            'content'          => 'required|string',
            'thumbnail'        => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'status'           => 'required|in:draft,published',
        ]);

        $newSlug = $v['slug'] ?? $v['title'];
        if ($newSlug !== $artikel->slug) {
            $v['slug'] = Article::generateSlug($newSlug, $artikel->id);
        } else {
            $v['slug'] = $artikel->slug;
        }

        if ($v['status'] === 'published' && !$artikel->published_at) {
            $v['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            if ($artikel->thumbnail) Storage::disk('public')->delete($artikel->thumbnail);
            $v['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $artikel->update($v);
        return redirect()->route('superadmin.artikel.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Article $artikel)
    {
        if ($artikel->thumbnail) Storage::disk('public')->delete($artikel->thumbnail);
        $artikel->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
