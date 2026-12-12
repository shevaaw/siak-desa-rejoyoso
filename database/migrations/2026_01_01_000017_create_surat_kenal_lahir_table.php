<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_kenal_lahir', function (Blueprint $table) {
            $table->id('id_kenal_lahir');

            // REVISI: Mengubah referensi tabel menjadi 'penduduks' dan kolom 'id'
            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('tempat_lahir_dilaporkan', 100);
            $table->date('tanggal_lahir_dilaporkan');
            $table->string('nama_saksi', 100)->nullable();
            $table->text('keterangan_tambahan')->nullable();
            $table->date('tanggal_pelaporan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_kenal_lahir');
    }
};