<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_terbit', function (Blueprint $table) {
            $table->id('id_surat');

            $table->string('nomor_registrasi', 50)->unique('uq_surat_nomor_registrasi')->comment('Hasil counter global');

            $table->foreignId('id_jenis_surat')
                ->constrained('jenis_surat', 'id_jenis_surat')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // REVISI: Mengubah referensi tabel menjadi 'penduduks' dan kolom 'id'
            $table->foreignId('id_penduduk')
                ->constrained('penduduks', 'id')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_wilayah')
                ->constrained('wilayah_administratif', 'id_wilayah')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_usaha')
                ->nullable()
                ->constrained('data_usaha', 'id_usaha')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kehilangan')
                ->nullable()
                ->constrained('data_kehilangan', 'id_kehilangan')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kenal_lahir')
                ->nullable()
                ->constrained('surat_kenal_lahir', 'id_kenal_lahir')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            // --- TAMBAHAN UNTUK SURAT KEMATIAN ---
            $table->foreignId('id_kematian')
                ->nullable()
                ->constrained('data_kematian', 'id_kematian')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            // -------------------------------------

            $table->string('snapshot_nama_penandatangan', 100);
            $table->string('snapshot_jabatan_penandatangan', 100);
            $table->string('snapshot_nama_jenis_surat', 150);
            $table->json('snapshot_data_penduduk')->comment('Field auto-fill terkunci pada momen terbit');

            $table->date('tanggal_terbit');
            $table->enum('status_surat', ['terbit', 'dibatalkan'])->default('terbit');
            $table->string('keterangan_pembatalan', 255)->nullable();
            $table->string('file_pdf_path', 255)->nullable(); // Menambahkan nullable agar tidak error saat proses pembuatan PDF

            $table->timestamps();

            $table->index('tanggal_terbit', 'idx_surat_tanggal_terbit');
            $table->index('status_surat', 'idx_surat_status');
            $table->index(['id_jenis_surat', 'tanggal_terbit'], 'idx_surat_jenis_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_terbit');
    }
};