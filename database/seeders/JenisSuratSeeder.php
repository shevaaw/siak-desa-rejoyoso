<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\PengaturanDesa;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID Pengaturan Desa pertama
        $pengaturan = PengaturanDesa::first();

        if (!$pengaturan) {
            $this->command->error('Gagal: Pengaturan Desa belum dibuat. Jalankan WilayahAdministratifSeeder terlebih dahulu.');
            return;
        }

        $jenisSurat = [
            [
                'id_pengaturan'         => $pengaturan->id_pengaturan,
                'nama_jenis_surat'      => 'Surat Keterangan Domisili (Umum)',
                'kode_klasifikasi'      => '470', // Kode administrasi kependudukan standar
                'pola_penandatangan'    => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif'          => true,
            ],
            [
                'id_pengaturan'         => $pengaturan->id_pengaturan,
                'nama_jenis_surat'      => 'Surat Keterangan Usaha',
                'kode_klasifikasi'      => '503',
                'pola_penandatangan'    => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif'          => true,
            ],
            [
                'id_pengaturan'         => $pengaturan->id_pengaturan,
                'nama_jenis_surat'      => 'Surat Keterangan Kehilangan',
                'kode_klasifikasi'      => '331',
                'pola_penandatangan'    => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif'          => true,
            ],
            [
                'id_pengaturan'         => $pengaturan->id_pengaturan,
                'nama_jenis_surat'      => 'Surat Kenal Lahir',
                'kode_klasifikasi'      => '474.1',
                'pola_penandatangan'    => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif'          => true,
            ],
            [
                'id_pengaturan' => $pengaturan->id_pengaturan,
                'nama_jenis_surat' => 'Surat Kematian',
                'kode_klasifikasi' => '472',
                'pola_penandatangan' => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif' => true,
            ],
            [
                'id_pengaturan'         => $pengaturan->id_pengaturan,
                'nama_jenis_surat'      => 'Formulir Biodata Penduduk',
                'kode_klasifikasi'      => '471', 
                'pola_penandatangan'    => 'kepala_desa_langsung',
                'template_field_config' => [],
                'status_aktif'          => true,
            ]
        ];

        foreach ($jenisSurat as $surat) {
            JenisSurat::firstOrCreate(
                 [
                    'id_pengaturan' => $surat['id_pengaturan'],
                    'nama_jenis_surat' => $surat['nama_jenis_surat'],
                ],
                $surat
             );
        }
    }
}