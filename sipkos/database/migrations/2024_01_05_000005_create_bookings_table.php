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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kos_id')->constrained('kos')->onDelete('cascade');
            $table->string('nomor_kamar');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir')->nullable();
            $table->decimal('harga_total', 10, 2);
            $table->enum('durasi', ['1bulan', '3bulan', '6bulan', '1tahun'])->default('1bulan');
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled', 'checked_in', 'checked_out'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
