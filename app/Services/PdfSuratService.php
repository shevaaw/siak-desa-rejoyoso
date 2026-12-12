<?php

namespace App\Services;

use App\Models\SuratTerbit;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPDF;

class PdfSuratService
{
    /**
     * Membuat objek PDF untuk Surat Umum (Surat Domisili, dsb yang tidak memiliki tabel child).
     *
     * @param SuratTerbit $surat (Pastikan snapshot data sudah valid)
     * @return DomPDF
     */
    public function generateSuratUmum(SuratTerbit $surat): DomPDF
    {
        // TODO: Buat template resources/views/pdf/surat_umum.blade.php
        // View akan menerima variable $surat yang berisi snapshot_data_penduduk (array)
        
        return Pdf::loadView('pdf.surat_umum', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }

    /**
     * Membuat objek PDF untuk Surat Keterangan Usaha.
     *
     * @param SuratTerbit $surat
     * @return DomPDF
     */
    public function generateSuratUsaha(SuratTerbit $surat): DomPDF
    {
        $surat->load([
            'dataUsaha',
            'wilayahAdministratif.pengaturanDesa',
        ]);
        
        return Pdf::loadView('pdf.surat_usaha', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }

    /**
     * Membuat objek PDF untuk Surat Keterangan Kehilangan.
     *
     * @param SuratTerbit $surat (Pastikan relasi 'dataKehilangan.referensiJenisDokumenHilang' sudah di-load)
     * @return DomPDF
     */
    public function generateSuratKehilangan(SuratTerbit $surat): DomPDF
    {
        $surat->load([
            'dataKehilangan.referensiJenisDokumenHilang',
            'wilayahAdministratif.pengaturanDesa'
        ]);

        
        return Pdf::loadView('pdf.surat_kehilangan', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }

    /**
     * Membuat objek PDF untuk Surat Kenal Lahir.
     *
     * @param SuratTerbit $surat (Pastikan relasi 'suratKenalLahir' sudah di-load)
     * @return DomPDF
     */
    public function generateSuratKenalLahir(SuratTerbit $surat): DomPDF
    {
        if (!$surat->relationLoaded('suratKenalLahir')) {
            $surat->load([
                'suratKenalLahir',
                'wilayahAdministratif.pengaturanDesa'
                ]);
        }

        return Pdf::loadView('pdf.surat_kenal_lahir', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }

    /**
     * Membuat objek PDF untuk Surat Keterangan Kematian.
     *
     * @param SuratTerbit $surat
     * @return DomPDF
     */
    public function generateSuratKematian(SuratTerbit $surat): DomPDF
    {
        if (!$surat->relationLoaded('dataKematian')) {
            $surat->load([
                'dataKematian',
                'wilayahAdministratif.pengaturanDesa'
            ]);
        }
        
        return Pdf::loadView('pdf.surat_kematian', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }

    /**
     * Membuat objek PDF untuk Formulir Biodata Penduduk (Kotak-kotak).
     *
     * @param SuratTerbit $surat
     * @return DomPDF
     */
    public function generateSuratBiodata(SuratTerbit $surat): DomPDF
    {
        if (!$surat->relationLoaded('wilayahAdministratif.pengaturanDesa')) {
            $surat->load([
                'wilayahAdministratif.pengaturanDesa'
            ]);
        }
        
        return Pdf::loadView('pdf.surat_biodata', compact('surat'))
                  ->setPaper('A4', 'portrait');
    }
}