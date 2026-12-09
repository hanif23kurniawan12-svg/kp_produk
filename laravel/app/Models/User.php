<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    /**
     * Field yang dapat diisi massal.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
    ];

    /**
     * Field yang disembunyikan dari serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast tipe data.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ===== Relasi =====

    /** Testimoni milik pengguna ini */
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /** Sesi chat milik pengguna ini */
    public function chatSessions()
    {
        return $this->hasMany(ChatSession::class);
    }

    /** Konsultasi milik pengguna ini */
    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    // ===== Helpers =====

    /** Cek apakah pengguna adalah admin */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /** URL avatar pengguna */
    public function avatarUrl(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=2E7D32&color=fff';
    }
}
