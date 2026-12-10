<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanans';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Mengambil daftar produk terlaris berdasarkan periode pembayaran
    public static function produkTerlaris($awal, $akhir, $limit = 5)
    {
        return static::query()
            ->join('produks', 'detail_pesanans.produk_id', '=', 'produks.id')
            ->whereHas('pesanan.pembayaran', function ($query) use ($awal, $akhir) {
                $query->where('status', 'paid')
                    ->whereBetween('waktu_bayar', [$awal, $akhir]);
            })
            ->select('produks.id', 'produks.nama')
            ->selectRaw('SUM(detail_pesanans.jumlah) as total_terjual')
            ->groupBy('produks.id', 'produks.nama')
            ->orderByDesc('total_terjual')
            ->limit($limit)
            ->get();
    }

    // Menghitung total seluruh produk yang terjual
    public static function totalProdukTerjual($awal, $akhir)
    {
        return static::query()
            ->whereHas('pesanan.pembayaran', function ($query) use ($awal, $akhir) {
                $query->where('status', 'paid')
                    ->whereBetween('waktu_bayar', [$awal, $akhir]);
            })
            ->sum('jumlah');
    }
}