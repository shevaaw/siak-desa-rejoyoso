<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id('id_jenis_surat');

            $table->foreignId('id_pengaturan')
                ->constrained('pengaturan_desa', 'id_pengaturan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_jenis_surat', 150);
            $table->string('kode_klasifikasi', 20)->nullable()->comment('Menunggu Validasi #10');
            $table->enum('pola_penandatangan', ['kepala_desa_langsung', 'an_kepala_desa_sekdes']);
            $table->json('template_field_config')->nullable();
            $table->boolean('status_aktif')->default(true)->comment('Non-delete');

            $table->timestamps();

            $table->unique(['nama_jenis_surat', 'status_aktif'], 'uq_jenis_surat_nama');
            $table->index('status_aktif', 'idx_jenis_surat_status_aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
