<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_terbit', function (Blueprint $table) {
            // 1. Hapus ikatan Foreign Key yang lama
            // Laravel secara otomatis mencari nama constraint default: surat_terbit_id_penduduk_foreign
            $table->dropForeign(['id_penduduk']);
            
            // 2. Buat ikatan Foreign Key baru ke tabel 'penduduks' kolom 'id'
            $table->foreign('id_penduduk')
                  ->references('id')
                  ->on('penduduks')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('surat_terbit', function (Blueprint $table) {
            // Hapus ikatan yang baru
            $table->dropForeign(['id_penduduk']);
            
            // Kembalikan ke yang salah (untuk keperluan rollback)
            $table->foreign('id_penduduk')
                  ->references('id_penduduk')
                  ->on('penduduk')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();
        });
    }
};