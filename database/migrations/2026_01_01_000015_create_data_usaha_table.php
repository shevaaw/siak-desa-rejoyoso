<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_usaha', function (Blueprint $table) {
            $table->id('id_usaha');

            // REVISI: Mengubah referensi tabel menjadi 'penduduks' dan kolom 'id'
            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('jenis_usaha', 150);
            $table->string('alamat_usaha', 255);
            $table->enum('status_usaha', ['aktif', 'tidak_aktif'])->default('aktif')->comment('Non-delete');
            $table->date('tanggal_dicatat');

            $table->timestamps();

            $table->index('status_usaha', 'idx_data_usaha_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_usaha');
    }
};