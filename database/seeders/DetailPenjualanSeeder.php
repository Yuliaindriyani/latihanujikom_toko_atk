<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Penjualan;
use App\Models\Barang;

class DetailPenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $penjualans = Penjualan::all();
        $barangs = Barang::all();

        if ($penjualans->count() == 0 || $barangs->count() == 0) {
            $this->command->info('Penjualan atau Barang belum ada.');
            return;
        }

        foreach ($penjualans as $penjualan) {
            $barang = $barangs->random();

            DB::table('detail_penjualans')->insert([
                'no_nota' => $penjualan->no_nota,
                'id_penjualan' => $penjualan->id,
                'id_barang' => $barang->id,
                'harga' => $barang->harga ?? 1000,
                'jumlah' => rand(1, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
