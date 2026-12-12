<?php

namespace App\Imports;

use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PendudukImport implements ToCollection, WithHeadingRow
{
    public $successCount = 0;
    public $failedRows = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $baris = $index + 2;

            if (empty($row['nik']) || empty($row['nama_lengkap']) || empty($row['no_kk'])) {
                $this->failedRows[] = "Baris {$baris} gagal: NIK, Nama, dan No KK wajib diisi.";
                continue;
            }

            if (Penduduk::where('nik', $row['nik'])->exists()) {
                $this->failedRows[] = "Baris {$baris} gagal: NIK {$row['nik']} sudah terdaftar.";
                continue;
            }

            $kk = KartuKeluarga::where('no_kk', $row['no_kk'])->first();
            if (!$kk) {
                $this->failedRows[] = "Baris {$baris} gagal: No KK {$row['no_kk']} belum ada di Master Kartu Keluarga.";
                continue;
            }

            try {
                Penduduk::create([
                    'nik'                 => $row['nik'],
                    'nama_lengkap'        => $row['nama_lengkap'],
                    'kartu_keluarga_id'   => $kk->id,
                    'no_kk'               => $kk->no_kk,
                    'jenis_kelamin'       => $row['jenis_kelamin'] ?? 'Laki-Laki',
                    
                    'tempat_lahir'        => $row['tempat_lahir'] ?? 'Tidak Diketahui',
                    'tanggal_lahir'       => $row['tanggal_lahir'] ?? '2000-01-01',
                    'golongan_darah'      => $row['golongan_darah'] ?? 'Tidak Tahu',
                    'status_perkawinan'   => $row['status_perkawinan'] ?? 'Belum Kawin',
                    
                    'alamat'              => $row['alamat'] ?? $kk->alamat ?? '-', 
            
                    'status_hubungan_keluarga' => $row['status_hubungan_keluarga'] ?? 'Lainnya',
                    
                    'agama'               => $row['agama'] ?? 'Islam',
                    'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? '-',
                    'pekerjaan'           => $row['pekerjaan'] ?? '-',
                    'status_penduduk'     => $row['status_penduduk'] ?? 'Tetap',
                    'rt'                  => $kk->rt,
                    'rw'                  => $kk->rw,
                    'dusun'               => $row['dusun'] ?? $kk->dusun,
                    'created_by'          => auth()->id() ?? 1,
                ]);

                $this->successCount++;

            } catch (\Exception $e) {
                $this->failedRows[] = "Baris {$baris} (NIK {$row['nik']}) gagal disimpan. Error DB: " . $e->getMessage();
            }
        }
    }
}