<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\LogMutasi;
use App\Models\SuratTerbit;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate    = $request->query('start_date');
        $endDate      = $request->query('end_date');
        $jenisLaporan = $request->query('jenis_laporan', 'kependudukan');

        $dataLaporan   = [];
        $totalBaris    = 0;
        $labelTotal    = 'Total';
        $namaKolom     = 'Kategori';
        $tanggalCetak  = Carbon::now()->translatedFormat('d F Y');

        if ($jenisLaporan === 'kependudukan') {
            $labelTotal = 'Total Penduduk';
            $namaKolom  = 'Kategori Kependudukan';
            
            $pendudukQuery = Penduduk::query();
            if ($startDate && $endDate) {
                $pendudukQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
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

            $totalBaris = (clone $pendudukQuery)->count();

        } elseif ($jenisLaporan === 'mutasi') {
            $labelTotal = 'Total Mutasi';
            $namaKolom  = 'Jenis Mutasi';
            
            $mutasiQuery = LogMutasi::query();
            if ($startDate && $endDate) {
                $mutasiQuery->whereBetween('tanggal_dicatat', [$startDate, $endDate]);
            }

            $dataLaporan = [
                ['kategori' => 'Lahir', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'lahir')->count()],
                ['kategori' => 'Meninggal', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'meninggal')->count()],
                ['kategori' => 'Pindah Masuk', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_masuk')->count()],
                ['kategori' => 'Pindah Keluar', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_keluar')->count()],
            ];
            $totalBaris = array_sum(array_column($dataLaporan, 'jumlah'));

        } elseif ($jenisLaporan === 'surat') {
            $labelTotal = 'Total Surat Terbit';
            $namaKolom  = 'Jenis Surat';
            
            $suratQuery = SuratTerbit::query();
            if ($startDate && $endDate) {
                $suratQuery->whereBetween('tanggal_terbit', [$startDate, $endDate]);
            }

            $rekapSurat = $suratQuery->with('jenisSurat')
                ->get()
                ->groupBy(function($item) {
                    return optional($item->jenisSurat)->nama_jenis_surat ?? 'Surat Lainnya';
                });

            foreach ($rekapSurat as $namaJenis => $items) {
                $dataLaporan[] = [
                    'kategori' => $namaJenis,
                    'jumlah'   => $items->count()
                ];
            }

            $totalBaris = $suratQuery->count();
        }

        return view('admin.laporan.index', compact(
            'dataLaporan',
            'totalBaris',
            'labelTotal',
            'namaKolom',
            'startDate',
            'endDate',
            'jenisLaporan',
            'tanggalCetak'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate    = $request->query('start_date');
        $endDate      = $request->query('end_date');
        $jenisLaporan = $request->query('jenis_laporan', 'kependudukan');

        return Excel::download(new LaporanExport($startDate, $endDate, $jenisLaporan), 'laporan-' . $jenisLaporan . '-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $startDate    = $request->query('start_date');
        $endDate      = $request->query('end_date');
        $jenisLaporan = $request->query('jenis_laporan', 'kependudukan');

        $dataLaporan  = [];
        $totalBaris   = 0;
        $labelTotal   = 'Total';
        $namaKolom    = 'Kategori';
        $tanggalCetak = Carbon::now()->translatedFormat('d F Y');

        if ($jenisLaporan === 'kependudukan') {
            $labelTotal = 'Total Penduduk';
            $namaKolom  = 'Kategori Kependudukan';
            $pendudukQuery = Penduduk::query();
            if ($startDate && $endDate) {
                $pendudukQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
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
            $totalBaris = (clone $pendudukQuery)->count();
        } elseif ($jenisLaporan === 'mutasi') {
            $labelTotal = 'Total Mutasi';
            $namaKolom  = 'Jenis Mutasi';
            $mutasiQuery = LogMutasi::query();
            if ($startDate && $endDate) {
                $mutasiQuery->whereBetween('tanggal_dicatat', [$startDate, $endDate]);
            }
            $dataLaporan = [
                ['kategori' => 'Lahir', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'lahir')->count()],
                ['kategori' => 'Meninggal', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'meninggal')->count()],
                ['kategori' => 'Pindah Masuk', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_masuk')->count()],
                ['kategori' => 'Pindah Keluar', 'jumlah' => (clone $mutasiQuery)->where('jenis_mutasi', 'pindah_keluar')->count()],
            ];
            $totalBaris = array_sum(array_column($dataLaporan, 'jumlah'));
        } elseif ($jenisLaporan === 'surat') {
            $labelTotal = 'Total Surat Terbit';
            $namaKolom  = 'Jenis Surat';
            $suratQuery = SuratTerbit::query();
            if ($startDate && $endDate) {
                $suratQuery->whereBetween('tanggal_terbit', [$startDate, $endDate]);
            }
            $rekapSurat = $suratQuery->with('jenisSurat')->get()->groupBy(function($item) {
                return optional($item->jenisSurat)->nama_jenis_surat ?? 'Surat Lainnya';
            });
            foreach ($rekapSurat as $namaJenis => $items) {
                $dataLaporan[] = ['kategori' => $namaJenis, 'jumlah' => $items->count()];
            }
            $totalBaris = $suratQuery->count();
        }

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('dataLaporan', 'totalBaris', 'labelTotal', 'namaKolom', 'startDate', 'endDate', 'jenisLaporan', 'tanggalCetak'));
        return $pdf->download('laporan-' . $jenisLaporan . '-' . date('Y-m-d') . '.pdf');
    }
}