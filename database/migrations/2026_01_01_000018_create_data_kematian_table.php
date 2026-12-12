<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_kematian', function (Blueprint $table) {
            $table->id('id_kematian');

            // Relasi ke master penduduk
            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_kematian');
            $table->string('penyebab_kematian', 150);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_kematian');
    }
};