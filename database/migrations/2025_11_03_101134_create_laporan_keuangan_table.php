<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_keuangan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->string('periode');
            $table->decimal('total_pemasukan', 15, 2);
            $table->decimal('total_pengeluaran', 15, 2);
            $table->decimal('laba_rugi', 15, 2);
            $table->string('disetujui_oleh')->nullable();
            $table->string('dibuat_oleh');
            $table->text('catatan')->nullable();
            $table->string('status')->default('Menunggu');
            $table->string('nomor_dokumen')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangan');
    }
};
