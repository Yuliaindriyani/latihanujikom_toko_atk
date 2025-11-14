<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';

    protected $fillable = [
        'no_nota',
        'id_pelanggan',
        'tgl',
        'total',
        'bayar',
        'diskon',
        'id_kasir',
        'status',
        'kembalian',
    ];


    // Relasi ke tabel pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id');
    }

    // Relasi ke tabel kasir
    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id');
    }

    // Relasi ke tabel detail_penjualans
    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id');
    }

    // Relasi many-to-many ke tabel barangs melalui tabel pivot "detail_penjualans"
    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'detail_penjualans', 'id_penjualan', 'id_barang')
            ->withPivot(['jumlah', 'subtotal'])
            ->withTimestamps();
    }


    // Hitung total setelah diskon
    public function getTotalSetelahDiskonAttribute()
    {
        $diskon = $this->diskon ?? 0;
        return $this->total - ($this->total * $diskon / 100);
    }

    // Hitung sisa bayar (jika belum lunas)
    public function getSisaBayarAttribute()
    {
        return max(0, $this->total - $this->bayar);
    }

    // Tentukan status otomatis
    public function getStatusAttribute($value)
    {
        if ($this->bayar >= $this->total) {
            return 'Lunas';
        }
        return $value ?? 'Belum Lunas';
    }
}
