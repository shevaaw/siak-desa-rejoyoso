<?php

namespace Database\Seeders;

use App\Models\ReferensiJenisDokumenHilang;
use Illuminate\Database\Seeder;

class ReferensiDokumenHilangSeeder extends Seeder
{
    public function run(): void
    {
        $dokumen = [
            ['nama_dokumen' => 'Kartu Tanda Penduduk (KTP)', 'urutan_tampil' => 1, 'status_aktif' => true],
            ['nama_dokumen' => 'Kartu Keluarga (KK)', 'urutan_tampil' => 2, 'status_aktif' => true],
            ['nama_dokumen' => 'Surat Izin Mengemudi (SIM)', 'urutan_tampil' => 3, 'status_aktif' => true],
            ['nama_dokumen' => 'Buku Pemilik Kendaraan Bermotor (BPKB)', 'urutan_tampil' => 4, 'status_aktif' => true],
            ['nama_dokumen' => 'Kartu ATM / Buku Tabungan', 'urutan_tampil' => 5, 'status_aktif' => true],
            ['nama_dokumen' => 'Lainnya', 'urutan_tampil' => 99, 'status_aktif' => true],
        ];

        foreach ($dokumen as $dok) {
            ReferensiJenisDokumenHilang::create($dok);
        }
    }
}