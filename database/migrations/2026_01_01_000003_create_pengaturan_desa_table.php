<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_desa', function (Blueprint $table) {
            $table->id('id_pengaturan');

            $table->foreignId('id_wilayah')
                ->constrained('wilayah_administratif', 'id_wilayah')
                ->unique('uq_pengaturan_wilayah')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_desa_resmi', 150);
            $table->string('alamat_kantor_desa', 255);
            $table->string('nama_kepala_desa', 100)->comment('Sumber snapshot penandatangan surat');
            $table->string('nama_sekretaris_desa', 100)->comment('Sumber snapshot penandatangan surat');
            $table->string('logo_desa', 255)->nullable()->comment('Path file, bukan BLOB');
            $table->string('kontak_kantor', 100)->nullable();
            $table->json('konten_halaman_publik')->nullable()->comment('Konten 7 halaman publik');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_desa');
    }
};
