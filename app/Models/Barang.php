<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    // Primary key default 'id', bisa dihapus karena Laravel sudah default
    // protected $primaryKey = 'id';

    protected $fillable = [
        'photo',
        'nama_barang',
        'harga',
        'satuan',
        'stok',
    ];

    // Relasi ke detail penjualan
    public function detailPenjualan()
    {
        // foreign key 'id_barang' di detail_penjualans, local key 'id' di barangs
        return $this->hasMany(DetailPenjualan::class, 'id_barang', 'id');
    }
}
