<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id(); // ID penjualan
            $table->string('no_nota')->unique(); // Nomor nota unik
            $table->foreignId('id_pelanggan')
                  ->nullable() // Boleh kosong
                  ->constrained('pelanggans') // Mengacu ke tabel pelanggans
                  ->onDelete('set null') // Jika pelanggan dihapus, set null
                  ->onUpdate('cascade');
            $table->foreignId('id_kasir')
                  ->constrained('kasirs') // Mengacu ke tabel kasirs
                  ->onDelete('cascade'); // Jika kasir dihapus, hapus penjualan
            $table->date('tgl'); // Tanggal penjualan
            $table->integer('total'); // Total harga
            $table->integer('bayar'); // Jumlah bayar
            $table->integer('diskon')->default(0); // Diskon default 0
            $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending'); // Status
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};