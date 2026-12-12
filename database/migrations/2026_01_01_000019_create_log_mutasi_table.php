<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_mutasi', function (Blueprint $table) {
            $table->id('id_mutasi');

            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('jenis_mutasi', ['lahir', 'meninggal', 'pindah_masuk', 'pindah_keluar']);

            $table->foreignId('id_status_kependudukan_sebelum')
                ->nullable()
                ->constrained('referensi_status_kependudukan', 'id_status_kependudukan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_status_kependudukan_sesudah')
                ->constrained('referensi_status_kependudukan', 'id_status_kependudukan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_peristiwa');
            $table->date('tanggal_dicatat');
            $table->text('keterangan')->nullable();

            $table->foreignId('id_kk_tujuan')
                ->nullable()
                ->constrained('kartu_keluargas', 'id')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_sebab_kematian')
                ->nullable()
                ->constrained('referensi_sebab_kematian', 'id_sebab_kematian')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->timestamps();

            $table->index(['jenis_mutasi', 'tanggal_peristiwa'], 'idx_mutasi_jenis_tanggal');
            $table->index(['jenis_mutasi', 'id_sebab_kematian'], 'idx_mutasi_sebab_jenis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_mutasi');
    }
};
