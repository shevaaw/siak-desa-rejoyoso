<?php

namespace App\Http\Controllers;

use App\Exports\KartuKeluargaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\KartuKeluargaRequest;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $kartuKeluargas = KartuKeluarga::query()
            ->select(['id', 'no_kk', 'kepala_keluarga_nama', 'dusun', 'rt', 'rw'])
            ->withCount('penduduks')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_kk', 'like', "%{$search}%")
                        ->orWhere('kepala_keluarga_nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('kepala_keluarga_nama')
            ->paginate(15)
            ->appends($request->query());

        return view('admin.kartu-keluarga.index', compact('kartuKeluargas'));
    }

    public function create()
    {
        return view('admin.kartu-keluarga.create');
    }

    public function store(KartuKeluargaRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        KartuKeluarga::create($data);

        return redirect()
            ->route('kartu-keluarga.index')
            ->with('success', 'Data kartu keluarga berhasil ditambahkan.');
    }

    public function show(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->loadCount('penduduks')
            ->load(['penduduks' => function ($query) {
                $query->orderByRaw("
                    CASE status_hubungan_keluarga
                        WHEN 'Kepala Keluarga' THEN 1
                        WHEN 'Suami' THEN 2
                        WHEN 'Istri' THEN 2
                        WHEN 'Anak' THEN 3
                        ELSE 4
                    END ASC
                ")->orderBy('nama_lengkap');
            }]);

        return view('admin.kartu-keluarga.show', compact('kartuKeluarga'));
    }

    public function edit(KartuKeluarga $kartuKeluarga)
    {
        return view('admin.kartu-keluarga.edit', compact('kartuKeluarga'));
    }

    public function update(KartuKeluargaRequest $request, KartuKeluarga $kartuKeluarga)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        DB::transaction(function () use ($data, $kartuKeluarga) {
            $oldNoKk = $kartuKeluarga->no_kk;
            
            // 1. Update data master Kartu Keluarga
            $kartuKeluarga->update($data);

            // 2. Sinkronisasi (Cascade Update) jika no_kk diubah
            if ($oldNoKk !== $data['no_kk']) {
                $kartuKeluarga->penduduks()->update(['no_kk' => $data['no_kk']]);
            }
        });

        return redirect()
            ->route('kartu-keluarga.index')
            ->with('success', 'Data kartu keluarga dan anggota keluarga berhasil diperbarui.');
    }

    public function destroy(KartuKeluarga $kartuKeluarga)
    {
        DB::transaction(function () use ($kartuKeluarga) {
            // 1. Hapus seluruh data penduduk di dalam KK ini (Soft Delete)
            $kartuKeluarga->penduduks()->delete();
            
            // 2. Hapus master Kartu Keluarga
            $kartuKeluarga->delete();
        });

        return redirect()
            ->route('kartu-keluarga.index')
            ->with('success', 'Data kartu keluarga beserta seluruh anggotanya berhasil dihapus.');
    }
    public function exportExcel(Request $request)
    {
    return Excel::download(new KartuKeluargaExport($request), 'Data_Kartu_Keluarga_SIAK.xlsx');
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\KartuKeluargaTemplateExport, 'Template_Import_Kartu_Keluarga.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv',
        ]);

        $import = new \App\Imports\KartuKeluargaImport();
        try {
            Excel::import($import, $request->file('file_excel'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor file: ' . $e->getMessage());
        }

        $pesan = "Berhasil mengimpor {$import->successCount} data Kartu Keluarga.";
        if (count($import->failedRows) > 0) {
            $pesan .= " Terdapat " . count($import->failedRows) . " data gagal diimpor.";
            return back()->with('success', $pesan)->with('error_rows', $import->failedRows);
        }

        return back()->with('success', $pesan);
    }
}