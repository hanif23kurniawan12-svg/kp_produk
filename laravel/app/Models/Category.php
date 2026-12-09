<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon'];

    /**
     * Auto-generate slug dari name saat membuat kategori.
     */
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /** Produk dalam kategori ini */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
