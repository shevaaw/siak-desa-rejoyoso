<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;
use App\Models\Penduduk;
use App\Models\LogMutasi;
use App\Models\KartuKeluarga;
use App\Models\SuratTerbit;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $row = Penduduk::query()->selectRaw("
            COUNT(*) as total_penduduk,
            SUM(CASE WHEN jenis_kelamin = 'Laki-Laki' THEN 1 ELSE 0 END) as total_laki_laki,
            SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as total_perempuan,
            SUM(CASE WHEN status_penduduk = 'Tetap' THEN 1 ELSE 0 END) as total_tetap,
            SUM(CASE WHEN status_penduduk = 'Pindah' THEN 1 ELSE 0 END) as total_pindah,
            SUM(CASE WHEN status_penduduk = 'Meninggal' THEN 1 ELSE 0 END) as total_meninggal
        ")->first();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $mutasiBulanIni = LogMutasi::query()
            ->whereMonth('tanggal_dicatat', $bulanIni)
            ->whereYear('tanggal_dicatat', $tahunIni)
            ->selectRaw("
                SUM(CASE WHEN jenis_mutasi = 'lahir' THEN 1 ELSE 0 END) as lahir,
                SUM(CASE WHEN jenis_mutasi = 'meninggal' THEN 1 ELSE 0 END) as meninggal,
                SUM(CASE WHEN jenis_mutasi = 'pindah_masuk' THEN 1 ELSE 0 END) as masuk,
                SUM(CASE WHEN jenis_mutasi = 'pindah_keluar' THEN 1 ELSE 0 END) as keluar
            ")->first();

        $totalKK = KartuKeluarga::count();
        
        $usiaProduktif = Penduduk::where('status_penduduk', 'Tetap')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 15 AND 64')
            ->count();

        $suratBulanIni = SuratTerbit::query()
            ->whereMonth('tanggal_terbit', $bulanIni)
            ->whereYear('tanggal_terbit', $tahunIni)
            ->count();

        $grafikDusunRaw = Penduduk::where('status_penduduk', 'Tetap')
            ->whereNotNull('dusun')
            ->select('dusun', DB::raw('count(*) as total'))
            ->groupBy('dusun')
            ->pluck('total', 'dusun')
            ->toArray();

        $mutasiTahunan = LogMutasi::select(
                DB::raw('MONTH(tanggal_dicatat) as bulan'),
                'jenis_mutasi',
                DB::raw('count(*) as total')
            )
            ->whereYear('tanggal_dicatat', $tahunIni)
            ->groupBy('bulan', 'jenis_mutasi')
            ->get();

        $dataMutasiTahunan = [
            'lahir'         => array_fill(0, 12, 0),
            'pindah_masuk'  => array_fill(0, 12, 0),
            'meninggal'     => array_fill(0, 12, 0),
            'pindah_keluar' => array_fill(0, 12, 0),
        ];

        foreach ($mutasiTahunan as $m) {
            $idx = $m->bulan - 1; // Array mulai dari 0
            if(isset($dataMutasiTahunan[$m->jenis_mutasi])) {
                $dataMutasiTahunan[$m->jenis_mutasi][$idx] = $m->total;
            }
        }

        $statistik = [
            'total_penduduk'   => (int) $row->total_penduduk,
            'total_laki_laki'  => (int) $row->total_laki_laki,
            'total_perempuan'  => (int) $row->total_perempuan,
            'total_tetap'      => (int) $row->total_tetap,
            'total_pindah'     => (int) $row->total_pindah,
            'total_meninggal'  => (int) $row->total_meninggal,
            
            'mutasi_lahir'     => (int) ($mutasiBulanIni->lahir ?? 0),
            'mutasi_meninggal' => (int) ($mutasiBulanIni->meninggal ?? 0),
            'mutasi_masuk'     => (int) ($mutasiBulanIni->masuk ?? 0),
            'mutasi_keluar'    => (int) ($mutasiBulanIni->keluar ?? 0),

            'total_kk'         => $totalKK,
            'usia_produktif'   => $usiaProduktif,
            'surat_bulan_ini'  => $suratBulanIni,
        ];

        $grafik = [
            'dusun_labels' => array_keys($grafikDusunRaw),
            'dusun_data'   => array_values($grafikDusunRaw),
            'mutasi'       => $dataMutasiTahunan,
        ];

        return view('admin.dashboard.index', compact('statistik', 'grafik'));
    }

    public function globalSearch(Request $request)
    {
        $keyword = $request->query('q');

        $penduduks = [];
        $kartuKeluargas = [];

        if ($keyword) {
            $penduduks = Penduduk::where('nik', 'like', "%{$keyword}%")
                ->orWhere('nama_lengkap', 'like', "%{$keyword}%")
                ->limit(5)
                ->get();

            $kartuKeluargas = KartuKeluarga::where('no_kk', 'like', "%{$keyword}%")
                ->orWhere('kepala_keluarga_nama', 'like', "%{$keyword}%")
                ->limit(5)
                ->get();
        }

        return view('admin.search-results', compact('keyword', 'penduduks', 'kartuKeluargas'));
    }
}