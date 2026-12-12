<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MutasiExport;
use App\Models\LogMutasi;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    public function index(Request $request)
    {
        $search      = $request->query('search');
        $jenisMutasi = $request->query('jenis_mutasi');
        $startDate   = $request->query('start_date');
        $endDate     = $request->query('end_date');

        $mutasis = LogMutasi::query()
            ->with(['penduduk.kartuKeluarga'])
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
            ->orderByDesc('tanggal_dicatat')
            ->paginate(15)
            ->appends($request->query());

        return view('admin.mutasi.index', compact('mutasis'));
    }

    public function create()
    {
        $penduduks = Penduduk::query()
            ->where('status_penduduk', 'Tetap')
            ->select(['id', 'nik', 'nama_lengkap', 'status_penduduk'])
            ->orderBy('nama_lengkap')
            ->get();
            
        $sebabKematian = DB::table('referensi_sebab_kematian')->get();

        return view('admin.mutasi.create', compact('penduduks', 'sebabKematian'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penduduk'       => ['required', 'exists:penduduks,id'],
            'jenis_mutasi'      => ['required', 'in:meninggal,pindah_keluar'],
            'tanggal_peristiwa' => ['required', 'date', 'before_or_equal:today'],
            'keterangan'        => ['nullable', 'string', 'max:255'],
            'id_sebab_kematian' => ['nullable', 'exists:referensi_sebab_kematian,id_sebab_kematian'],
        ]);

        DB::transaction(function () use ($validated) {
            $penduduk = Penduduk::findOrFail($validated['id_penduduk']);
            
            $statusPendudukBaru = $validated['jenis_mutasi'] === 'meninggal' ? 'Meninggal' : 'Pindah';
            
            $refStatus = DB::table('referensi_status_kependudukan')
                ->where('nama_status_kependudukan', 'like', "%{$statusPendudukBaru}%")
                ->first();
                
            if ($refStatus) {
                $idStatusSesudah = $refStatus->id_status_kependudukan;
            } else {
                $fallbackStatus = DB::table('referensi_status_kependudukan')->first();
                $idStatusSesudah = $fallbackStatus ? $fallbackStatus->id_status_kependudukan : null;
            }

            LogMutasi::create([
                'id_penduduk'                    => $penduduk->id,
                'jenis_mutasi'                   => $validated['jenis_mutasi'],
                'id_status_kependudukan_sesudah' => $idStatusSesudah,
                'tanggal_peristiwa'              => $validated['tanggal_peristiwa'],
                'tanggal_dicatat'                => now(),
                'keterangan'                     => $validated['keterangan'],
                'id_sebab_kematian'              => $validated['jenis_mutasi'] === 'meninggal' ? $validated['id_sebab_kematian'] : null,
            ]);

            $penduduk->update([
                'status_penduduk' => $statusPendudukBaru,
                'updated_by'      => auth()->id(),
            ]);
        });

        return redirect()
            ->route('mutasi.index')
            ->with('success', 'Data mutasi berhasil dicatat.');
    }

    public function show($id_mutasi)
    {
        $mutasi = LogMutasi::with(['penduduk.kartuKeluarga'])->findOrFail($id_mutasi);
        
        $sebabKematian = null;
        if ($mutasi->id_sebab_kematian) {
            $sebabKematian = DB::table('referensi_sebab_kematian')
                ->where('id_sebab_kematian', $mutasi->id_sebab_kematian)
                ->first();
        }

        return view('admin.mutasi.show', compact('mutasi', 'sebabKematian'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new MutasiExport($request), 'Rekap_Mutasi_Penduduk.xlsx');
    }
    public function exportPdf($id_mutasi)
    {
        $mutasi = LogMutasi::with(['penduduk.kartuKeluarga'])->findOrFail($id_mutasi);
        
        $sebabKematian = null;
        if ($mutasi->id_sebab_kematian) {
            $sebabKematian = DB::table('referensi_sebab_kematian')
                ->where('id_sebab_kematian', $mutasi->id_sebab_kematian)
                ->first();
        }

        $pdf = Pdf::loadView('admin.mutasi.pdf', compact('mutasi', 'sebabKematian'));
        
        return $pdf->download('Bukti_Mutasi_' . ($mutasi->penduduk->nik ?? '000') . '.pdf');
    }
}