<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah_administratif', function (Blueprint $table) {
            $table->id('id_wilayah');

            $table->char('kode_provinsi', 2)->comment('Kode BPS 2 digit');
            $table->char('kode_kabupaten', 4)->comment('Kode BPS 4 digit (termasuk provinsi)');
            $table->char('kode_kecamatan', 6)->comment('Kode BPS 6 digit');
            $table->string('kode_desa', 4)->comment('String, bukan CHAR - antisipasi ambiguitas 2 vs 4 digit');

            $table->string('nama_provinsi', 100);
            $table->string('nama_kabupaten', 100);
            $table->string('nama_kecamatan', 100);
            $table->string('nama_desa', 100);

            $table->timestamps();

            $table->unique(
                ['kode_provinsi', 'kode_kabupaten', 'kode_kecamatan', 'kode_desa'],
                'uq_wilayah_kode'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah_administratif');
    }
};
