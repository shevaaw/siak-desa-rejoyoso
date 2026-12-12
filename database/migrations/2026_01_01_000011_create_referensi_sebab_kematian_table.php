<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referensi_sebab_kematian', function (Blueprint $table) {
            $table->id('id_sebab_kematian');

            $table->string('nama_sebab', 100);
            $table->unsignedSmallInteger('urutan_tampil')->default(0)->comment('Urutan dropdown UI');
            $table->boolean('status_aktif')->default(true)->comment('Non-delete');

            $table->timestamps();

            $table->unique(['nama_sebab', 'status_aktif'], 'uq_sebab_kematian_nama');
            $table->index(['urutan_tampil', 'status_aktif'], 'idx_sebab_kematian_urutan_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensi_sebab_kematian');
    }
};
