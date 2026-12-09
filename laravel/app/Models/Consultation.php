<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'user_id',
        'prescription_image',
        'schedule',
        'status',
        'notes',
    ];

    protected $casts = [
        'schedule' => 'datetime',
    ];

    /** Pengguna yang mengajukan konsultasi */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** URL gambar resep */
    public function prescriptionUrl(): ?string
    {
        if ($this->prescription_image) {
            return asset('storage/' . $this->prescription_image);
        }
        return null;
    }

    /** Label status dalam Bahasa Indonesia */
    public function statusLabel(): string
    {
        return match($this->status) {
            'menunggu'  => 'Menunggu',
            'diproses'  => 'Diproses',
            'selesai'   => 'Selesai',
            default     => 'Tidak Diketahui',
        };
    }

    /** Warna badge status */
    public function statusColor(): string
    {
        return match($this->status) {
            'menunggu'  => 'yellow',
            'diproses'  => 'blue',
            'selesai'   => 'green',
            default     => 'gray',
        };
    }
}
