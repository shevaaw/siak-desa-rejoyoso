<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiSebabKematianSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_sebab' => 'Sakit Biasa / Tua', 'urutan_tampil' => 1],
            ['nama_sebab' => 'Wabah Penyakit', 'urutan_tampil' => 2],
            ['nama_sebab' => 'Kecelakaan', 'urutan_tampil' => 3],
            ['nama_sebab' => 'Kriminalitas', 'urutan_tampil' => 4],
            ['nama_sebab' => 'Bunuh Diri', 'urutan_tampil' => 5],
            ['nama_sebab' => 'Lainnya', 'urutan_tampil' => 6],
        ];

        $now = now();
        foreach ($data as &$item) {
            $item['status_aktif'] = true;
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('referensi_sebab_kematian')->insert($data);
    }
}