<?php

namespace App\Services;

use App\Models\JenisSurat;
use App\Models\SuratTerbit;
use App\Models\WilayahAdministratif;
use Illuminate\Support\Carbon;

class NomorRegistrasiService
{

    private function getNextNomorRegister(int $tahun): string
    {
        $lastSurat = SuratTerbit::whereYear('tanggal_terbit', $tahun)
            ->lockForUpdate()
            ->latest('id_surat')
            ->first();

        if ($lastSurat) {
            $parts = explode('/', $lastSurat->nomor_registrasi);
            $nextNumber = intval($parts[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function generate(int $idJenisSurat, ?string $tanggalTerbit = null): string
    {
        $tanggal = $tanggalTerbit ? Carbon::parse($tanggalTerbit) : Carbon::now();
        $tahun = $tanggal->year;

        $jenisSurat = JenisSurat::findOrFail($idJenisSurat);
        $kodeKlasifikasi = $jenisSurat->kode_klasifikasi;

        $nomorRegister = $this->getNextNomorRegister($tahun);

        $wilayah = WilayahAdministratif::first();
        $kodeWilayah = $wilayah ? sprintf('%s.%s.%s.%s', 
            $wilayah->kode_provinsi, 
            $wilayah->kode_kabupaten, 
            $wilayah->kode_kecamatan, 
            $wilayah->kode_desa
        ) : '35.07.03.2009'; 
        
        return sprintf('%s/%s/%s/%s', 
            $kodeKlasifikasi, 
            $nomorRegister, 
            $kodeWilayah, 
            $tahun
        );
    }
}