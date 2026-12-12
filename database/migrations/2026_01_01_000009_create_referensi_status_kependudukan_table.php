<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referensi_status_kependudukan', function (Blueprint $table) {
            $table->id('id_status_kependudukan');

            $table->string('nama_status_kependudukan', 100);
            $table->unsignedSmallInteger('urutan_tampil')->default(0)->comment('Urutan dropdown UI');
            $table->boolean('status_aktif')->default(true)->comment('Non-delete');

            $table->timestamps();

            $table->unique(['nama_status_kependudukan', 'status_aktif'], 'uq_status_kependudukan_nama');
            $table->index(['urutan_tampil', 'status_aktif'], 'idx_status_kependudukan_urutan_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensi_status_kependudukan');
    }
};
