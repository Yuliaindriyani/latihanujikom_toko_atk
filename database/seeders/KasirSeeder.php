<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KasirSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kasirs')->insert([
            [
                'nama' => 'Rena',
                'username' => 'rena123',
                'email' => 'rena@gmail.com',
                'password' => Hash::make('87654321'),
            ],
        ]);
    }
}
