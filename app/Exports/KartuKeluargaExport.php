<?php

namespace App\Exports;

use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class KartuKeluargaExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $search = $this->request->query('search');

        return KartuKeluarga::query()
            ->withCount('penduduks') 
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_kk', 'like', "%{$search}%")
                        ->orWhere('kepala_keluarga_nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'No. KK', 'Nama Kepala Keluarga', 'Alamat', 
            'RT', 'RW', 'Dusun', 'Jumlah Anggota Keluarga'
        ];
    }

    public function map($kk): array
    {
        return [
            $kk->no_kk,
            $kk->kepala_keluarga_nama,
            $kk->alamat,
            $kk->rt,
            $kk->rw,
            $kk->dusun,
            $kk->penduduks_count ?? 0,
        ];
    }
}