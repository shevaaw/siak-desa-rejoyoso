<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiStatusKawinSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_status_kawin' => 'Belum Kawin', 'urutan_tampil' => 1],
            ['nama_status_kawin' => 'Kawin', 'urutan_tampil' => 2],
            ['nama_status_kawin' => 'Cerai Hidup', 'urutan_tampil' => 3],
            ['nama_status_kawin' => 'Cerai Mati', 'urutan_tampil' => 4],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_status_kawin')->insert($data);
    }
}