<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'sender_type',
        'message',
        'attachment_path',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected $appends = [
        'attachment_url',
    ];

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachmentUrl();
    }

    /** Sesi chat yang memiliki pesan ini */
    public function session()
    {
        return $this->belongsTo(ChatSession::class, 'session_id');
    }

    /** URL lampiran gambar jika ada */
    public function attachmentUrl(): ?string
    {
        if ($this->attachment_path) {
            return asset('storage/' . $this->attachment_path);
        }
        return null;
    }
}
