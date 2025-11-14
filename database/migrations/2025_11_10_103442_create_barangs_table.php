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
        Schema::create('barangs', function (Blueprint $table) {
            // Primary key
            $table->id(); // otomatis membuat kolom 'id' bertipe BIGINT AUTO_INCREMENT

            // Kolom data barang
            $table->string('photo')->nullable(); // foto barang (boleh kosong)
            $table->string('nama_barang', 100); // nama barang
            $table->integer('harga'); // harga barang
            $table->string('satuan', 20); // contoh: pcs, box, pack
            $table->integer('stok'); // jumlah stok barang

            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};