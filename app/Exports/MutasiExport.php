<?php

namespace App\Exports;

use App\Models\LogMutasi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MutasiExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $search      = $this->request->query('search');
        $jenisMutasi = $this->request->query('jenis_mutasi');
        $startDate   = $this->request->query('start_date');
        $endDate     = $this->request->query('end_date');

        return LogMutasi::query()
            ->with(['penduduk'])
            ->when($search, function ($query, $search) {
                $query->whereHas('penduduk', function ($q) use ($search) {
                    $q->where('nik', 'like', "%{$search}%")
                      ->orWhere('nama_lengkap', 'like', "%{$search}%");
                });
            })
            ->when($jenisMutasi, function ($query, $jenis) {
                $query->where('jenis_mutasi', $jenis);
            })
            ->when($startDate, function ($query, $start) {
                $query->whereDate('tanggal_dicatat', '>=', $start);
            })
            ->when($endDate, function ($query, $end) {
                $query->whereDate('tanggal_dicatat', '<=', $end);
            })
            ->orderByDesc('tanggal_dicatat');
    }

    public function headings(): array
    {
        return [
            'NIK',
            'Nama Lengkap',
            'Jenis Mutasi',
            'Tanggal Peristiwa',
            'Tanggal Dicatat',
            'Keterangan'
        ];
    }

    public function map($mutasi): array
    {
        $jenis = $mutasi->jenis_mutasi;
        if ($jenis === 'lahir') $jenis = 'Kelahiran Baru';
        elseif ($jenis === 'pindah_masuk') $jenis = 'Pindah Masuk';
        elseif ($jenis === 'meninggal') $jenis = 'Meninggal Dunia';
        elseif ($jenis === 'pindah_keluar') $jenis = 'Pindah Keluar';

        return [
            $mutasi->penduduk->nik ?? '-',
            $mutasi->penduduk->nama_lengkap ?? '-',
            $jenis,
            $mutasi->tanggal_peristiwa ? $mutasi->tanggal_peristiwa->format('d/m/Y') : '-',
            $mutasi->tanggal_dicatat ? $mutasi->tanggal_dicatat->format('d/m/Y') : '-',
            $mutasi->keterangan ?? '-'
        ];
    }
}