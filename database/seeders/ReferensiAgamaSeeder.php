<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiAgamaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_agama' => 'Islam', 'urutan_tampil' => 1],
            ['nama_agama' => 'Kristen', 'urutan_tampil' => 2],
            ['nama_agama' => 'Katolik', 'urutan_tampil' => 3],
            ['nama_agama' => 'Hindu', 'urutan_tampil' => 4],
            ['nama_agama' => 'Buddha', 'urutan_tampil' => 5],
            ['nama_agama' => 'Konghucu', 'urutan_tampil' => 6],
            ['nama_agama' => 'Aliran Kepercayaan', 'urutan_tampil' => 7],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_agama')->insert($data);
    }
}