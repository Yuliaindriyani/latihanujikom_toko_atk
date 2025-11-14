<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Kasir extends Authenticatable
{
    use Notifiable;

    protected $table = 'kasirs';  // Sesuaikan dengan nama tabel jika berbeda

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke model Penjualan (hasMany)
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_kasir');
    }
}
