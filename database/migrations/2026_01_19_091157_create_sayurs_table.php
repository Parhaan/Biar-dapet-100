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
        Schema::create('sayurs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Sayur
            $table->decimal('price', 10, 2); // Harga (pake decimal biar aman)
            $table->integer('stok'); // Stok
            $table->string('satuan'); // Request: Satuan (misal: "Ikat", "Kg", "Bungkus")
            $table->string('image_url')->nullable(); // Request: Path Gambar (boleh kosong dulu)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sayurs');
    }
};
