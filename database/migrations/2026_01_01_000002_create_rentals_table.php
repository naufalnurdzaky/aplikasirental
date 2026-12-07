<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->string('nama_penyewa');
            $table->string('no_hp');
            $table->string('no_ktp');
            $table->text('alamat');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali_rencana');
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->integer('lama_sewa');
            $table->unsignedBigInteger('total_sewa');
            $table->integer('hari_terlambat')->default(0);
            $table->unsignedBigInteger('total_denda')->default(0);
            $table->unsignedBigInteger('total_bayar');
            $table->enum('status', ['disewa', 'selesai', 'batal'])->default('disewa');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
