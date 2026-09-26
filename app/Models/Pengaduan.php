<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'nama', 'email', 'aduan', 'foto', 'status'])]
class Pengaduan extends Model
{
    use HasFactory;

    /**
     * Customer (user) yang mengajukan pengaduan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL publik untuk foto lampiran pengaduan.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    /**
     * Label status yang mudah dibaca.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            default => 'Baru',
        };
    }
}
