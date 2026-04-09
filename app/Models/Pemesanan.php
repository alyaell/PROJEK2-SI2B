<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'pelanggan_id',
        'paket_id',
        'tanggal_acara',
        'lokasi',
        'latitude',
        'longitude',
        'alamat_lengkap',
        'harga',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'harga' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function jadwal(): HasOne
    {
        return $this->hasOne(Jadwal::class);
    }

    // Status helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDikonfirmasi(): bool
    {
        return $this->status === 'dikonfirmasi';
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    public function isDibatalkan(): bool
    {
        return $this->status === 'dibatalkan';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            'dikonfirmasi' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            'selesai' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
            'dibatalkan' => 'bg-red-500/10 text-red-400 border-red-500/20',
            default => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
        };
    }

    public function getTotalDibayarAttribute(): float
    {
        return $this->pembayaran->where('status', '!=', 'gagal')->sum('total');
    }

    public function getSisaBayarAttribute(): float
    {
        return $this->harga - $this->total_dibayar;
    }
}
