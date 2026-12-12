<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referensi_hubungan_keluarga', function (Blueprint $table) {
            $table->id('id_hubungan_keluarga');

            $table->string('nama_hubungan_keluarga', 100);
            $table->unsignedSmallInteger('urutan_tampil')->default(0)->comment('Urutan dropdown UI');
            $table->boolean('status_aktif')->default(true)->comment('Non-delete');

            $table->timestamps();

            $table->unique(['nama_hubungan_keluarga', 'status_aktif'], 'uq_hubungan_keluarga_nama');
            $table->index(['urutan_tampil', 'status_aktif'], 'idx_hubungan_keluarga_urutan_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensi_hubungan_keluarga');
    }
};
