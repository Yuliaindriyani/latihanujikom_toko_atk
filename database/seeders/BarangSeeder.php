<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'photo' => 'pulpen.jpg',
                'nama_barang' => 'Pulpen',
                'harga' => 2500,
                'satuan' => 'pcs',
                'stok' => 100,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'photo' => 'buku.jpg',
                'nama_barang' => 'Buku Tulis',
                'harga' => 5000,
                'satuan' => 'pcs',
                'stok' => 50,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'photo' => 'stapler.jpg',
                'nama_barang' => 'Stapler',
                'harga' => 15000,
                'satuan' => 'pcs',
                'stok' => 30,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
