<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'kategori',
        'gambar'
    ];

    // Relasi: satu kategori bisa punya banyak produk
    public function produk()
    {
        return $this->hasMany(Produk::class, 'fid_kategori');
    }
}