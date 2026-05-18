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
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kos');
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->text('alamat');
            $table->string('kota');
            $table->string('provinsi');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('nomor_telepon');
            $table->string('email')->nullable();
            $table->string('image')->nullable();
            $table->integer('jumlah_kamar');
            $table->integer('kamar_terisi')->default(0);
            $table->decimal('harga_perbulan', 10, 2);
            $table->decimal('harga_per_tahun', 10, 2)->nullable();
            $table->enum('tipe_kos', ['putra', 'putri', 'campur'])->default('putra');
            $table->enum('status', ['tersedia', 'penuh', 'maintenance'])->default('tersedia');
            $table->integer('rating')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
