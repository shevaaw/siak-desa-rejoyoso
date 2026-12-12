<?php

namespace App\Exports;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PendudukExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $search = $this->request->query('search');
        $dusun = $this->request->query('dusun');
        $statusPenduduk = $this->request->query('status_penduduk');

        return Penduduk::query()
            ->with('kartuKeluarga')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nik', 'like', "%{$search}%")
                        ->orWhere('nama_lengkap', 'like', "%{$search}%");
                });
            })
            ->when($dusun, function ($query, $dusun) {
                $query->where('dusun', $dusun);
            })
            ->when($statusPenduduk, function ($query, $statusPenduduk) {
                $query->where('status_penduduk', $statusPenduduk);
            })
            ->orderBy('nama_lengkap');
    }

    public function headings(): array
    {
        return [
            'No. KK', 'NIK', 'Nama Lengkap', 'Jenis Kelamin', 'Tempat Lahir', 
            'Tanggal Lahir', 'Agama', 'Status Perkawinan', 'Pendidikan', 
            'Pekerjaan', 'Hubungan Keluarga', 'Status Penduduk', 
            'Alamat', 'RT', 'RW', 'Dusun'
        ];
    }

    public function map($penduduk): array
    {
        return [
            $penduduk->kartuKeluarga->no_kk ?? '-',
            $penduduk->nik,
            $penduduk->nama_lengkap,
            $penduduk->jenis_kelamin,
            $penduduk->tempat_lahir,
            $penduduk->tanggal_lahir ? date('d/m/Y', strtotime($penduduk->tanggal_lahir)) : '-',
            $penduduk->agama,
            $penduduk->status_perkawinan,
            $penduduk->pendidikan_terakhir,
            $penduduk->pekerjaan,
            $penduduk->status_hubungan_keluarga,
            $penduduk->status_penduduk,
            $penduduk->alamat,
            $penduduk->rt,
            $penduduk->rw,
            $penduduk->dusun,
        ];
    }
}