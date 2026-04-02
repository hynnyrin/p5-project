<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'tanggal_pembelian',
        'total_harga',
        'fid_admin',
        'fid_produk',
        'detail', // bisa berisi jumlah qty, catatan, dll
        'total_keuntungan'
    ];

    // Relasi ke admin (kasir yang melakukan transaksi)
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'fid_admin');
    }

    // Relasi ke produk yang dibeli
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'fid_produk');
    }
}