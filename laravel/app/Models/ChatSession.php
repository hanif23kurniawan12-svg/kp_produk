<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_phone',
        'token',
        'topic',
        'status',
        'rating',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /** Pengguna terdaftar pemilik sesi */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Semua pesan dalam sesi ini */
    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'session_id');
    }

    /** Pesan terakhir dalam sesi */
    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class, 'session_id')->latestOfMany();
    }

    /** Jumlah pesan yang belum dibaca */
    public function unreadCount(): int
    {
        return $this->messages()->where('is_read', false)
                    ->where('sender_type', '!=', 'admin')
                    ->count();
    }

    /** Nama pengirim (pengguna atau tamu) */
    public function senderName(): string
    {
        if ($this->user) {
            return $this->user->name;
        }
        return $this->guest_name ?? 'Tamu';
    }

    /** Scope: hanya sesi yang masih terbuka */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
}
