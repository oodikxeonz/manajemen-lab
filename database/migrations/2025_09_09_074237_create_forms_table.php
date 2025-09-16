<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tes', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel barangs
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');

            $table->string('nama_peminjam');
            $table->integer('jumlah');         // langsung include kolom jumlah
            $table->integer('lab')->default(json_encode([]));
              // multi-lab
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tes');
    }
};
