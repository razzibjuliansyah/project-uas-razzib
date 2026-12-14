<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'gambar', 'nama_produk', 'bahan', 'harga', 'pengrajin', 'deskripsi',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_produk';
    }

    public function getGambarUrlAttribute(): string
    {
        return asset('images/produk/' . $this->gambar);
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
