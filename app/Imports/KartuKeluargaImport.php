<?php

namespace App\Imports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class KartuKeluargaImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public $successCount = 0;
    public $failedRows = [];

    public function model(array $row)
    {
        if (empty($row['nomor_kk']) || empty($row['kepala_keluarga'])) {
            $this->failedRows[] = "Nomor KK " . ($row['nomor_kk'] ?? 'Kosong') . " gagal: Kolom utama (No KK / Kepala Keluarga) wajib diisi.";
            return null;
        }

        if (KartuKeluarga::where('no_kk', $row['nomor_kk'])->exists()) {
            $this->failedRows[] = "Nomor KK {$row['nomor_kk']} sudah terdaftar di database.";
            return null;
        }

        $this->successCount++;

        return new KartuKeluarga([
            'no_kk'                => $row['nomor_kk'],
            'kepala_keluarga_nama' => $row['kepala_keluarga'],
            'alamat'               => $row['alamat'] ?? '-',
            'rt'                   => $row['rt'] ?? '-',
            'rw'                   => $row['rw'] ?? '-',
            'dusun'                => $row['dusun'] ?? '-',
        ]);
    }
}