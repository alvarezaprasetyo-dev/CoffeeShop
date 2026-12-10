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

    // Mengambil pendapatan bulanan berdasarkan periode
    public static function pendapatanPerBulan($awal, $akhir)
    {
        return static::query()
            ->where('status', 'paid')
            ->whereBetween('waktu_bayar', [$awal, $akhir])
            ->selectRaw("DATE_FORMAT(waktu_bayar, '%Y-%m') as bulan")
            ->selectRaw('SUM(jumlah) as total')
            ->groupByRaw("DATE_FORMAT(waktu_bayar, '%Y-%m')")
            ->orderBy('bulan')
            ->pluck('total', 'bulan');
    }

    // Menghitung jumlah transaksi berhasil berdasarkan periode
    public static function totalTransaksiPeriode($awal, $akhir)
    {
        return static::query()
            ->where('status', 'paid')
            ->whereBetween('waktu_bayar', [$awal, $akhir])
            ->count();
    }
}