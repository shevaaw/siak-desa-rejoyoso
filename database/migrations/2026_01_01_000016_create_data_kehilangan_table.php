<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_kehilangan', function (Blueprint $table) {
            $table->id('id_kehilangan');

            // REVISI: Mengubah referensi tabel menjadi 'penduduks' dan kolom 'id'
            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_jenis_dokumen_hilang')
                ->constrained('referensi_jenis_dokumen_hilang', 'id_jenis_dokumen_hilang')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->char('nik_dokumen', 16)->nullable();
            $table->date('tanggal_kehilangan');
            $table->text('kronologi_kehilangan');
            $table->string('lokasi_kehilangan', 255)->nullable();
            $table->date('tanggal_dicatat');

            $table->timestamps();

            $table->index('tanggal_kehilangan', 'idx_kehilangan_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_kehilangan');
    }
};