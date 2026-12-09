<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komoditas_id')->constrained('komoditas')->cascadeOnDelete();
            $table->enum('jenis', ['basah', 'kering_matahari', 'oven']);
            $table->unsignedBigInteger('harga_per_kg')->default(0);
            $table->decimal('stok_kg', 12, 2)->default(0);
            $table->timestamp('stok_diperbarui_at')->nullable();
            $table->timestamps();
            $table->unique(['komoditas_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian');
    }
};