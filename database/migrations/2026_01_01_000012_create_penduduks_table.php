<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();

            $table->string('nik', 16)->unique();
            $table->string('no_kk', 16);

            $table->string('nama_lengkap', 100);
            $table->string('jenis_kelamin', 20);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');

            $table->string('agama', 20);
            $table->string('status_perkawinan', 20);

            $table->string('pekerjaan', 50)->nullable();
            $table->string('pendidikan_terakhir', 30)->nullable();

            $table->string('golongan_darah', 15)->default('Tidak Tahu');

            $table->text('alamat');
            $table->string('rt', 3);
            $table->string('rw', 3);
            $table->string('dusun', 50)->nullable();

            $table->string('status_hubungan_keluarga', 30);

            $table->string('kewarganegaraan', 5)->default('WNI');
            $table->string('status_penduduk', 20)->default('Tetap');

            $table->string('nama_ayah', 100)->nullable();
            $table->string('nama_ibu', 100)->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('no_kk');
            $table->index(['rt', 'rw']);
            $table->index('status_penduduk');
            $table->index('dusun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};