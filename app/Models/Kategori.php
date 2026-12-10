<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama',
        'parent_id',
    ];

    // Relasi kategori utama
    public function parent()
    {
        return $this->belongsTo(Kategori::class, 'parent_id');
    }

    // Relasi subkategori
    public function children()
    {
        return $this->hasMany(Kategori::class, 'parent_id');
    }

    // Relasi produk
    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}