<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'nama',
        'deskripsi',
        'inklusi',
        'durasi',
        'jumlah_pemain',
        'harga',
        'gambar',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_active' => 'boolean',
            'inklusi' => 'array',
            'jumlah_pemain' => 'integer',
        ];
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
