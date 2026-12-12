<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referensi_agama', function (Blueprint $table) {
            $table->id('id_agama');

            $table->string('nama_agama', 100);
            $table->unsignedSmallInteger('urutan_tampil')->default(0)->comment('Urutan dropdown UI');
            $table->boolean('status_aktif')->default(true)->comment('Non-delete');

            $table->timestamps();

            $table->unique(['nama_agama', 'status_aktif'], 'uq_agama_nama');
            $table->index(['urutan_tampil', 'status_aktif'], 'idx_agama_urutan_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensi_agama');
    }
};
