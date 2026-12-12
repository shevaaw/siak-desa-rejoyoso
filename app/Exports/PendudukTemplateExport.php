<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PendudukTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect([
            [
                'nik'                 => '3507041234560001',
                'nama_lengkap'        => 'Ahmad Fauzi',
                'no_kk'               => '3507040101230000', // Wajib diisi!
                'jenis_kelamin'       => 'Laki-Laki',
                'agama'               => 'Islam',
                'pendidikan_terakhir' => 'SMA',
                'pekerjaan'           => 'Petani',
                'status_penduduk'     => 'Tetap',
                'dusun'               => 'Krajan',
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'nik',
            'nama_lengkap',
            'no_kk',
            'jenis_kelamin',
            'agama',
            'pendidikan_terakhir',
            'pekerjaan',
            'status_penduduk',
            'dusun',
        ];
    }
}