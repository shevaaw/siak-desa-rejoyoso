<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KartuKeluargaTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect([
            [
                'nomor_kk'       => '3507040101230001',
                'kepala_keluarga'=> 'Budi Santoso',
                'alamat'         => 'Jl. Melati No. 10',
                'rt'             => '001',
                'rw'             => '002',
                'dusun'          => 'Krajan',
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'nomor_kk',
            'kepala_keluarga',
            'alamat',
            'rt',
            'rw',
            'dusun',
        ];
    }
}