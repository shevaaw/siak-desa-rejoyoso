<?php

namespace Database\Seeders;

use App\Models\PengaturanDesa;
use App\Models\WilayahAdministratif;
use Illuminate\Database\Seeder;

class WilayahAdministratifSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Wilayah Administratif
        $wilayah = WilayahAdministratif::create([
            'kode_provinsi'  => '35',
            'kode_kabupaten' => '07',
            'kode_kecamatan' => '03', // Sesuaikan dengan kode wilayah asli
            'kode_desa'      => '2001',
            'nama_provinsi'  => 'Jawa Timur',
            'nama_kabupaten' => 'Malang',
            'nama_kecamatan' => 'Bantur', // Asumsi dari konteks Rejoyoso
            'nama_desa'      => 'Rejoyoso',
        ]);

        // 2. Buat Pengaturan Desa terkait (Dibutuhkan oleh SuratTerbitService)
        PengaturanDesa::create([
            'id_wilayah'            => $wilayah->id_wilayah,
            'nama_desa_resmi'       => 'Pemerintah Desa Rejoyoso',
            'alamat_kantor_desa'    => 'Jl. Raya Rejoyoso, Kecamatan Bantur, Kabupaten Malang',
            'nama_kepala_desa'      => 'Bapak Kepala Desa', // Silakan ubah jika ada nama spesifik
            'nama_sekretaris_desa'  => 'Bapak Sekretaris Desa',
            'logo_desa'             => null,
            'kontak_kantor'         => '081234567890',
            'konten_halaman_publik' => [], // Cast to array dari Model
        ]);
    }
}