<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiPekerjaanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_pekerjaan' => 'Belum/Tidak Bekerja', 'urutan_tampil' => 1],
            ['nama_pekerjaan' => 'Mengurus Rumah Tangga', 'urutan_tampil' => 2],
            ['nama_pekerjaan' => 'Pelajar/Mahasiswa', 'urutan_tampil' => 3],
            ['nama_pekerjaan' => 'Pensiunan', 'urutan_tampil' => 4],
            ['nama_pekerjaan' => 'Pegawai Negeri Sipil (PNS)', 'urutan_tampil' => 5],
            ['nama_pekerjaan' => 'Tentara Nasional Indonesia (TNI)', 'urutan_tampil' => 6],
            ['nama_pekerjaan' => 'Kepolisian RI (POLRI)', 'urutan_tampil' => 7],
            ['nama_pekerjaan' => 'Karyawan Swasta', 'urutan_tampil' => 8],
            ['nama_pekerjaan' => 'Wiraswasta', 'urutan_tampil' => 9],
            ['nama_pekerjaan' => 'Petani/Pekebun', 'urutan_tampil' => 10],
            ['nama_pekerjaan' => 'Nelayan/Perikanan', 'urutan_tampil' => 11],
            ['nama_pekerjaan' => 'Buruh Harian Lepas', 'urutan_tampil' => 12],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_pekerjaan')->insert($data);
    }
}