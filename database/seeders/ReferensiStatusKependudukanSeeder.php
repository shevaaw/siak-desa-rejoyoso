<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiStatusKependudukanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_status_kependudukan' => 'Tetap', 'urutan_tampil' => 1],
            ['nama_status_kependudukan' => 'Pindah', 'urutan_tampil' => 2],
            ['nama_status_kependudukan' => 'Meninggal', 'urutan_tampil' => 3],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_status_kependudukan')->insert($data);
    }
}