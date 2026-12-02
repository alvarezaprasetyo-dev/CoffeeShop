<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'pesanan_id',
        'metode',
        'referensi_gateway',
        'snap_token',
        'payment_url',
        'jumlah',
        'status',
        'waktu_bayar',
    ];

    protected $casts = [
        'waktu_bayar' => 'datetime',
        'jumlah' => 'decimal:2',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}