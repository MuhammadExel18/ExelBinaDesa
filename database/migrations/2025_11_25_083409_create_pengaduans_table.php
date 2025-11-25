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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id('pengaduan_id');
            $table->string('nomor_tiket')->unique();
            $table->foreignId('warga_id')->constrained('wargas', 'warga_id')->onDelete('cascade');
            $table->foreignId('kategori_id')->constrained('kategori_pengaduans', 'kategori_id')->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi');
            $table->enum('status', ['Baru', 'Proses', 'Selesai', 'Ditolak'])->default('Baru');
            $table->string('lampiran_bukti')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
