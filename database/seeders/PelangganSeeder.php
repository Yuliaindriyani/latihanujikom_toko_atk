<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pelanggans')->insert([
            [
                'nama_pelanggan' => 'Citra',
                'no_telp' => '081234567890',
                'alamat' => 'Jl. Merpati No. 10, Jakarta',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_pelanggan' => 'Budi',
                'no_telp' => '082134567891',
                'alamat' => 'Jl. Melati No. 15, Jakarta',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_pelanggan' => 'Tari',
                'no_telp' => '083234567892',
                'alamat' => 'Jl. Mawar No. 20, Jakarta',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
