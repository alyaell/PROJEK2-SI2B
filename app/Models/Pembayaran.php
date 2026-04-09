<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pemesanan_id',
        'metode',
        'total',
        'status',
        'bukti_bayar',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'tanggal_bayar' => 'date',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }
}
