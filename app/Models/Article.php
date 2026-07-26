<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'user_id', 'title', 'slug', 'category', 'excerpt',
        'content', 'thumbnail', 'meta_title', 'meta_description',
        'status', 'views', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function getSeoTitle(): string
    {
        return $this->meta_title ?: $this->title . ' — E-TestGo';
    }

    public function getSeoDescription(): string
    {
        $desc = $this->meta_description ?: $this->excerpt;
        return Str::limit(strip_tags($desc ?? ''), 155);
    }

    public function getThumbnailUrl(): string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('images/logo.png');
    }

    public function getPublicUrl(): string
    {
        return url('/artikel/' . $this->slug);
    }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $base = $slug;
        $i    = 1;
        while (true) {
            $query = static::where('slug', $slug);
            if ($ignoreId) $query->where('id', '!=', $ignoreId);
            if (!$query->exists()) break;
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public static function categories(): array
    {
        return [
            'berita'     => 'Berita',
            'tips'       => 'Tips & Trik',
            'panduan'    => 'Panduan',
            'pengumuman' => 'Pengumuman',
        ];
    }

    public function getCategoryLabel(): string
    {
        return static::categories()[$this->category] ?? ucfirst($this->category);
    }
}
