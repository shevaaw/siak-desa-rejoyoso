<?php

namespace App\Exports;

use App\Models\Penduduk;
use App\Models\LogMutasi;
use App\Models\SuratTerbit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\DB;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $jenisLaporan;

    public function __construct($startDate = null, $endDate = null, $jenisLaporan = 'kependudukan')
    {
        $this->startDate    = $startDate;
        $this->endDate      = $endDate;
        $this->jenisLaporan = $jenisLaporan;
    }

    public function collection()
    {
        $dataLaporan = [];

        if ($this->jenisLaporan === 'kependudukan') {
            $pendudukQuery = Penduduk::query();
            if ($this->startDate && $this->endDate) {
                $pendudukQuery->whereBetween('created_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59']);
            }
            $dataLaporan = [
                ['kategori' => 'Laki-laki', 'jumlah' => (clone $pendudukQuery)->where('jenis_kelamin', 'Laki-Laki')->count()],
                ['kategori' => 'Perempuan', 'jumlah' => (clone $pendudukQuery)->where('jenis_kelamin', 'Perempuan')->count()],
                ['kategori' => 'Agama Islam', 'jumlah' => (clone $pendudukQuery)->where('agama', 'Islam')->count()],
                ['kategori' => 'Agama Kristen', 'jumlah' => (clone $pendudukQuery)->where('agama', 'Kristen')->count()],
                ['kategori' => 'Agama Katolik', 'jumlah' => (clone $pendudukQuery)->where('agama', 'Katolik')->count()],
                ['kategori' => 'Pendidikan SD', 'jumlah' => (clone $pendudukQuery)->where('pendidikan_terakhir', 'LIKE', '%SD%')->count()],
                ['kategori' => 'Pendidikan SMP', 'jumlah' => (clone $pendudukQuery)->where('pendidikan_terakhir', 'LIKE', '%SMP%')->count()],
                ['kategori' => 'Pendidikan SMA', 'jumlah' => (clone $pendudukQuery)->where('pendidikan_terakhir', 'LIKE', '%SMA%')->count()],
                ['kategori' => 'Pekerjaan Petani', 'jumlah' => (clone $pendudukQuery)->where('pekerjaan', 'LIKE', '%Petani%')->count()],
                ['kategori' => 'Status - Tetap', 'jumlah' => (clone $pendudukQuery)->where('status_penduduk', 'Tetap')->count()],
                ['kategori' => 'Status - Pindah', 'jumlah' => (clone $pendudukQuery)->where('status_penduduk', 'Pindah')->count()],
                ['kategori' => 'Status - Meninggal', 'jumlah' => (clone $pendudukQuery)->where('status_penduduk', 'Meninggal')->count()],
            ];
            $dusunList = (clone $pendudukQuery)->select('dusun', DB::raw('count(*) as jumlah'))->groupBy('dusun')->get();
            foreach ($dusunList as $dusun) {
                if (!empty($dusun->dusun)) {
                    $dataLaporan[] = ['kategori' => 'Dusun ' . $dusun->dusun, 'jumlah' => $dusun->jumlah];
                }
            }
        } elseif ($this->jenisLaporan === 'mutasi') {
            $mutasiQuery = LogMutasi::query();
            if ($this->startDate && $this->endDate) {
                $mutasiQuery->whereBetween('tanggal_dicatat', [$this->startDate, $this->endDate]);
            }
            $dataLaporan = [
                ['kategori' => 'Lahir', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'lahir')->count()],
                ['kategori' => 'Meninggal', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'meninggal')->count()],
                ['kategori' => 'Pindah Masuk', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_masuk')->count()],
                ['kategori' => 'Pindah Keluar', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_keluar')->count()],
            ];
        } elseif ($this->jenisLaporan === 'surat') {
            $suratQuery = SuratTerbit::query();
            if ($this->startDate && $this->endDate) {
                $suratQuery->whereBetween('tanggal_terbit', [$this->startDate, $this->endDate]);
            }
            $rekapSurat = $suratQuery->with('jenisSurat')->get()->groupBy(function($item) {
                return optional($item->jenisSurat)->nama_jenis_surat ?? 'Surat Lainnya';
            });
            foreach ($rekapSurat as $namaJenis => $items) {
                $dataLaporan[] = ['kategori' => $namaJenis, 'jumlah' => $items->count()];
            }
        }

        return collect($dataLaporan);
    }

    public function headings(): array
    {
        $namaKolom = 'Kategori';
        if ($this->jenisLaporan === 'mutasi') $namaKolom = 'Jenis Mutasi';
        if ($this->jenisLaporan === 'surat') $namaKolom = 'Jenis Surat';

        return [$namaKolom, 'Jumlah'];
    }

    public function map($row): array
    {
        return [$row['kategori'], $row['jumlah']];
    }
}