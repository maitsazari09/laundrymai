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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pelanggan');
        $table->string('no_hp');
        $table->foreignId('layanan_id')
            ->constrained('layanans')
            ->cascadeOnDelete();
        $table->decimal('berat', 8, 2);
        $table->decimal('total_harga', 12, 2);
        $table->enum('status', ['Proses', 'Selesai'])
            ->default('Proses');
        $table->date('tanggal_masuk');
        $table->date('tanggal_selesai')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
