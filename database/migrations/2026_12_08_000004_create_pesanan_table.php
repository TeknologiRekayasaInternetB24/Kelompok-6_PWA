<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama_pembeli');
            $table->string('no_wa', 20);
            $table->foreignId('varian_id')->constrained('varian')->restrictOnDelete();
            $table->decimal('jumlah_kg', 12, 2);
            $table->unsignedBigInteger('harga_per_kg');
            $table->unsignedBigInteger('total');
            $table->enum('tipe_bayar', ['penuh', 'dp']);
            $table->enum('metode', ['tunai', 'transfer']);
            $table->enum('status', ['menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai'])
                  ->default('menunggu_konfirmasi');
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->enum('jenis', ['penuh', 'dp', 'pelunasan']);
            $table->unsignedBigInteger('nominal');
            $table->string('bukti');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'ditolak'])->default('menunggu');
            $table->text('catatan_penolakan')->nullable();
            $table->foreignId('dikonfirmasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
    }
};