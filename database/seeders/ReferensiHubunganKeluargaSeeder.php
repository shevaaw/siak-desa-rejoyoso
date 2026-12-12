<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiHubunganKeluargaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_hubungan_keluarga' => 'Kepala Keluarga', 'urutan_tampil' => 1],
            ['nama_hubungan_keluarga' => 'Suami', 'urutan_tampil' => 2],
            ['nama_hubungan_keluarga' => 'Istri', 'urutan_tampil' => 3],
            ['nama_hubungan_keluarga' => 'Anak', 'urutan_tampil' => 4],
            ['nama_hubungan_keluarga' => 'Menantu', 'urutan_tampil' => 5],
            ['nama_hubungan_keluarga' => 'Cucu', 'urutan_tampil' => 6],
            ['nama_hubungan_keluarga' => 'Orang Tua', 'urutan_tampil' => 7],
            ['nama_hubungan_keluarga' => 'Mertua', 'urutan_tampil' => 8],
            ['nama_hubungan_keluarga' => 'Famili Lain', 'urutan_tampil' => 9],
            ['nama_hubungan_keluarga' => 'Pembantu', 'urutan_tampil' => 10],
            ['nama_hubungan_keluarga' => 'Lainnya', 'urutan_tampil' => 11],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_hubungan_keluarga')->insert($data);
    }
}