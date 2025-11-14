<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailPenjualansTable extends Migration
{
    public function up(): void
{
    Schema::create('detail_penjualans', function (Blueprint $table) {
        $table->id(); // Kolom id otomatis
        $table->string('no_nota'); // Kolom no_nota yang ditambahkan
        $table->foreignId('id_penjualan') // Foreign key yang mengacu ke tabel penjualans
              ->constrained('penjualans') // Menentukan relasi dengan penjualans
              ->onDelete('cascade'); // Jika penjualan dihapus, detail penjualan ikut dihapus
        $table->foreignId('id_barang') // Foreign key yang mengacu ke tabel barangs
              ->constrained('barangs') // Menentukan relasi dengan barangs
              ->onDelete('cascade'); // Jika barang dihapus, detail penjualan terkait ikut dihapus
        $table->integer('harga');
        $table->integer('jumlah');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualans');
    }
}