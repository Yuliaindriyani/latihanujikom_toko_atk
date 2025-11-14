<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kasir;
use App\Models\Pelanggan;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {

        $kasirs = Kasir::all();
        $pelanggans = Pelanggan::all();

        if ($kasirs->isEmpty() || $pelanggans->isEmpty()) {
            $this->command->info('Kasir atau Pelanggan belum ada.');
            return;
        }

        $today = Carbon::now()->format('Y-m-d');
        $counter = 1;
        $penjualansData = [];

        foreach ($pelanggans as $pelanggan) {
            $kasir = $kasirs->random();
            $no_nota = 'INV-' . date('Y') . '-' . str_pad($counter, 3, '0', STR_PAD_LEFT);

            $penjualansData[] = [
                'no_nota' => $no_nota,
                'id_pelanggan' => $pelanggan->id,
                'id_kasir' => $kasir->id,
                'tgl' => $today,
                'total' => rand(5000, 20000),
                'bayar' => rand(5000, 20000),
                'diskon' => rand(0, 500),
                'status' => 'lunas',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $counter++;
        }

        DB::table('penjualans')->insert($penjualansData);
    }
}
