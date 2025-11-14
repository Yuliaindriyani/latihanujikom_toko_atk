<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{

    // Fillable untuk update & create
    protected $fillable = [
        'nama_pelanggan',
        'no_telp',
        'alamat'
    ];

    // Relasi ke Penjualan
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }
}
