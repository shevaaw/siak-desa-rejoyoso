<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\SuratTerbit;
use App\Models\WilayahAdministratif;
use Illuminate\Http\Request;

class SuratWebController extends Controller
{
    public function index(Request $request)
    {
        $suratTerbits = SuratTerbit::query()
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        return view('admin.surat.index', compact('suratTerbits'));
    }

    public function create()
    {
        return view('admin.surat.create');
    }

    public function form($type)
    {
        $validTypes = ['umum', 'usaha', 'kehilangan', 'kenal-lahir', 'kematian', 'biodata'];
        
        if (!in_array($type, $validTypes)) {
            abort(404);
        }

        // Ambil ID Wilayah dari database (record desa utama)
        $wilayah = WilayahAdministratif::firstOrFail();

        if ($type === 'umum') {
            // Menggunakan kode klasifikasi 470 untuk Surat Keterangan Domisili/Umum
            $jenisSurat = JenisSurat::where('kode_klasifikasi', '470')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            return view('admin.surat.form_umum', compact('penduduks', 'wilayah', 'jenisSurat'));
        }
        // --- TAMBAHKAN BLOK INI UNTUK SURAT USAHA ---
        elseif ($type === 'usaha') {
            // Sesuaikan kode klasifikasi jika di database JenisSurat Anda menggunakan kode lain
            $jenisSurat = JenisSurat::where('kode_klasifikasi', '503')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            return view('admin.surat.form_usaha', compact('penduduks', 'wilayah', 'jenisSurat'));
        }
        // ---------------------------------------------
        // --- TAMBAHKAN BLOK INI UNTUK SURAT KEHILANGAN ---
        elseif ($type === 'kehilangan') {

            $jenisSurat = JenisSurat::where('kode_klasifikasi', '331')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            $jenisDokumen = \App\Models\ReferensiJenisDokumenHilang::where('status_aktif', true)
                ->orderBy('urutan_tampil')
                ->get();
                
            return view('admin.surat.form_kehilangan', compact('penduduks', 'wilayah', 'jenisSurat', 'jenisDokumen'));
        }

        elseif ($type === 'kenal-lahir') {
            $jenisSurat = JenisSurat::where('kode_klasifikasi', '474.1')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            return view('admin.surat.form_kenal_lahir', compact('penduduks', 'wilayah', 'jenisSurat'));
        }
        // ----------------------------------------------------
        elseif ($type === 'kematian') {
            $jenisSurat = JenisSurat::where('kode_klasifikasi', '472')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            return view('admin.surat.form_kematian', compact('penduduks', 'wilayah', 'jenisSurat'));
        }

        elseif ($type === 'biodata') {
            $jenisSurat = JenisSurat::where('kode_klasifikasi', '471')->firstOrFail();

            $penduduks = Penduduk::select('id', 'nik', 'nama_lengkap')
                ->orderBy('nama_lengkap')
                ->get();
                
            return view('admin.surat.form_biodata', compact('penduduks', 'wilayah', 'jenisSurat'));
        }
        // ----------------------------------------------------
        return "Berhasil mengakses rute. Ini adalah form untuk tipe: " . strtoupper($type);
    }

    public function show($id)
    {
        $surat = \App\Models\SuratTerbit::with([
            'jenisSurat', 
            'penduduk' => function ($query) {
                $query->withTrashed();
            },
            'wilayahAdministratif'
        ])->findOrFail($id);

        return view('admin.surat.show', compact('surat'));
    }
}