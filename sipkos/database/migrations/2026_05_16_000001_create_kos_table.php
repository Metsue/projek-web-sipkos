<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('address');
            $table->string('city');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 0);
            $table->string('gender');
            $table->json('facilities')->nullable();
            $table->json('rules')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('rooms')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
