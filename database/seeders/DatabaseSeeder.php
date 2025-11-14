<?php

namespace Database\Seeders;

use App\Models\Kasir;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(KasirSeeder::class);
        $this->call(PelangganSeeder::class);
        $this->call(BarangSeeder::class);
        $this->call(PenjualanSeeder::class);
        $this->call(DetailPenjualanSeeder::class);
    }
}
