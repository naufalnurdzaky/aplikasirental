<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mobil');
            $table->string('merk');
            $table->string('plat_nomor')->unique();
            $table->integer('tahun');
            $table->string('kategori'); // MPV, SUV, City Car, Luxury
            $table->enum('transmisi', ['Automatic', 'Manual'])->default('Automatic');
            $table->integer('kapasitas')->default(4);
            $table->unsignedBigInteger('harga_per_hari');
            $table->unsignedBigInteger('denda_per_hari');
            $table->string('gambar')->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'perawatan'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
