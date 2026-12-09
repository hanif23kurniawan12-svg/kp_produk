<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'rating',
        'content',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'rating'      => 'integer',
    ];

    /** Pengguna yang memberi testimoni */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Scope: hanya testimoni yang disetujui */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
