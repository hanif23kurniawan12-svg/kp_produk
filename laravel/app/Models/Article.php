<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'published_at',
    ];

    /**
     * Relasi ke User (Penulis Artikel)
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Auto-generate slug dari title.
     */
    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    /** Scope: hanya artikel yang sudah dipublikasi */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /** URL thumbnail artikel */
    public function thumbnailUrl(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        return asset('images/article-placeholder.jpg');
    }

    /** Ringkasan otomatis dari content jika excerpt kosong */
    public function getExcerptAttribute($value): string
    {
        return $value ?: Str::limit(strip_tags($this->content), 150);
    }
}
