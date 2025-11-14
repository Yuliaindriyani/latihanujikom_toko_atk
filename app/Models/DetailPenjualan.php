<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_penjualans';
    protected $primaryKey = 'id_detail';
    public $timestamps = false; // Tidak menggunakan timestamps, jika perlu set true

    protected $fillable = [
        'id_penjualan',
        'id_barang',
        'harga',
        'jumlah',
        'subtotal',  // Jika subtotal dihitung otomatis, bisa dipertimbangkan untuk tidak dimasukkan ke fillable
    ];

    /**
     * Relasi ke model Penjualan
     * Setiap detail penjualan milik satu transaksi penjualan
     */
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id');
    }

    /**
     * Relasi ke model Barang
     * Setiap detail berhubungan dengan satu barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }

    /**
     * Accessor untuk menghitung subtotal (harga * jumlah)
     * Jika subtotal tidak disimpan di database, hitung saat akses
     */
    public function getSubtotalAttribute()
    {
        return $this->harga * $this->jumlah;
    }
}
