<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratUmumRequest;
use App\Http\Requests\StoreSuratUsahaRequest;
use App\Http\Requests\StoreSuratKehilanganRequest;
use App\Http\Requests\StoreSuratKenalLahirRequest;
use App\Http\Requests\StoreSuratKematianRequest;
use App\Http\Requests\StoreSuratBiodataRequest;
use App\Http\Requests\UpdateStatusSuratRequest;
use App\Models\SuratTerbit;
use App\Services\SuratTerbitService;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratTerbitController extends Controller
{
   
    public function __construct(
        protected SuratTerbitService $suratTerbitService
    ) {}

    public function storeUmum(StoreSuratUmumRequest $request): JsonResponse
    {
        $surat = $this->suratTerbitService->storeUmum($request->validated());

        return response()->json([
            'message' => 'Surat Umum berhasil diterbitkan',
            'data'    => $surat
        ], 201);
    }

    public function storeUsaha(StoreSuratUsahaRequest $request): JsonResponse
    {
        $surat = $this->suratTerbitService->storeUsaha($request->validated());

        return response()->json([
            'message' => 'Surat Usaha berhasil diterbitkan',
            'data'    => $surat
        ], 201);
    }

    public function storeKehilangan(StoreSuratKehilanganRequest $request): JsonResponse
    {
        $surat = $this->suratTerbitService->storeKehilangan($request->validated());

        return response()->json([
            'message' => 'Surat Kehilangan berhasil diterbitkan',
            'data'    => $surat
        ], 201);
    }

    public function storeKenalLahir(StoreSuratKenalLahirRequest $request): JsonResponse
    {
        $surat = $this->suratTerbitService->storeKenalLahir($request->validated());

        return response()->json([
            'message' => 'Surat Kenal Lahir berhasil diterbitkan',
            'data'    => $surat
        ], 201);
    }

    public function storeKematian(StoreSuratKematianRequest $request)
    {
        try {
            $surat = $this->suratTerbitService->storeKematian($request->validated());
            
            return response()->json([
                'status'  => 'success',
                'message' => 'Surat Keterangan Kematian berhasil dibuat.',
                'data'    => $surat
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data surat.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function storeBiodata(StoreSuratBiodataRequest $request)
    {
        try {
            $surat = $this->suratTerbitService->storeBiodata($request->validated());
            
            return response()->json([
                'status'  => 'success',
                'message' => 'Surat Biodata Penduduk berhasil dibuat.',
                'data'    => $surat
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data surat.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function cetakPdf($id)
    {
        \Carbon\Carbon::setLocale('id');

        $surat = SuratTerbit::with(['penduduk', 'jenisSurat', 'wilayahAdministratif'])->findOrFail($id);

        $rt2Digit = str_pad((int) ($surat->penduduk->rt ?? 0), 2, '0', STR_PAD_LEFT);
        $rw2Digit = str_pad((int) ($surat->penduduk->rw ?? 0), 2, '0', STR_PAD_LEFT);

        $kades = "ABDUL MANAF";
        $sekdes = "MUHAMMAD MAHRUM";

        $pdf = Pdf::loadView('admin.surat.pdf_template', compact('surat', 'rt2Digit', 'rw2Digit', 'kades', 'sekdes'));
        
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Surat-' . ($surat->nomor_surat ?? $id) . '.pdf');
    }

    public function updateStatus(UpdateStatusSuratRequest $request, SuratTerbit $suratTerbit): JsonResponse
    {
        $surat = $this->suratTerbitService->updateStatus($suratTerbit, $request->validated());

        return response()->json([
            'message' => 'Status surat berhasil diperbarui',
            'data'    => $surat
        ], 200);
    }
}