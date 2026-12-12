<?php

namespace App\Http\Controllers;

use App\Exports\PendudukExport;
use App\Imports\PendudukImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\PendudukRequest;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\LogMutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $dusun = $request->query('dusun');
        $statusPenduduk = $request->query('status_penduduk');

        $statusOptions = ['Tetap', 'Pindah', 'Meninggal'];

        $penduduks = Penduduk::query()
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
            ->when($statusPenduduk && in_array($statusPenduduk, $statusOptions, true), function ($query) use ($statusPenduduk) {
                $query->where('status_penduduk', $statusPenduduk);
            })
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->appends($request->query());

        $dusunOptions = Penduduk::query()
            ->whereNotNull('dusun')
            ->distinct()
            ->orderBy('dusun')
            ->pluck('dusun');

        return view('admin.penduduk.index', compact('penduduks', 'dusunOptions', 'statusOptions'));
    }

    public function create()
    {
        $kartuKeluargas = KartuKeluarga::query()
            ->select(['id', 'no_kk', 'kepala_keluarga_nama'])
            ->orderBy('kepala_keluarga_nama')
            ->get();

        return view('admin.penduduk.create', compact('kartuKeluargas'));
    }

    public function store(PendudukRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $kartuKeluarga = KartuKeluarga::query()->findOrFail($data['kartu_keluarga_id']);
            $data['no_kk'] = $kartuKeluarga->no_kk;
            $data['created_by'] = auth()->id();
            
            $jenisPendaftaran = $data['jenis_pendaftaran'];
            unset($data['jenis_pendaftaran']);

            $penduduk = Penduduk::create($data);

            if (in_array($jenisPendaftaran, ['lahir', 'pindah_masuk'])) {
                $refStatus = DB::table('referensi_status_kependudukan')
                    ->where('nama_status_kependudukan', 'Tetap')
                    ->first();
                
                $idStatusTetap = $refStatus ? $refStatus->id_status_kependudukan : 1;

                LogMutasi::create([
                    'id_penduduk'                    => $penduduk->id,
                    'jenis_mutasi'                   => $jenisPendaftaran,
                    'id_status_kependudukan_sesudah' => $idStatusTetap,
                    'tanggal_peristiwa'              => $jenisPendaftaran === 'lahir' ? $penduduk->tanggal_lahir : now(),
                    'tanggal_dicatat'                => now(),
                    'keterangan'                     => 'Pencatatan otomatis dari form tambah penduduk.',
                ]);
            }
        });

        return redirect()
            ->route('penduduk.index')
            ->with('success', 'Data penduduk dan/atau mutasi berhasil ditambahkan.');
    }

    public function show(Penduduk $penduduk)
    {
        $penduduk->load('kartuKeluarga');

        return view('admin.penduduk.show', compact('penduduk'));
    }

    public function edit(Penduduk $penduduk)
    {
        $kartuKeluargas = KartuKeluarga::query()
            ->select(['id', 'no_kk', 'kepala_keluarga_nama'])
            ->orderBy('kepala_keluarga_nama')
            ->get();

        return view('admin.penduduk.edit', compact('penduduk', 'kartuKeluargas'));
    }

    public function update(PendudukRequest $request, Penduduk $penduduk)
    {
        $data = $request->validated();
        
        if (isset($data['jenis_pendaftaran'])) {
            unset($data['jenis_pendaftaran']);
        }

        $kartuKeluarga = KartuKeluarga::query()->findOrFail($data['kartu_keluarga_id']);
        $data['no_kk'] = $kartuKeluarga->no_kk;
        $data['updated_by'] = auth()->id();

        $penduduk->update($data);

        return redirect()
            ->route('penduduk.index')
            ->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Penduduk $penduduk)
    {
        $penduduk->delete();

        return redirect()
            ->route('penduduk.index')
            ->with('success', 'Data penduduk berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new PendudukExport($request), 'Data_Penduduk_SIAK.xlsx');
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\PendudukTemplateExport, 'Template_Import_Penduduk.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv',
        ]);

        $import = new PendudukImport();
        try {
            Excel::import($import, $request->file('file_excel'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor file: ' . $e->getMessage());
        }

        $pesan = "Berhasil mengimpor {$import->successCount} data penduduk.";
        if (count($import->failedRows) > 0) {
            $pesan .= " Terdapat " . count($import->failedRows) . " data gagal diimpor.";
            return back()->with('success', $pesan)->with('error_rows', $import->failedRows);
        }

        return back()->with('success', $pesan);
    }
}