<?php

namespace App\Services;

use App\Models\SuratTerbit;
use App\Models\DataUsaha;
use App\Models\DataKehilangan;
use App\Models\SuratKenalLahir;
use App\Models\DataKematian;
use App\Models\Biodata;
use App\Models\Penduduk;
use App\Models\JenisSurat;
use App\Models\PengaturanDesa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuratTerbitService
{
    public function __construct(
        protected NomorRegistrasiService $nomorRegistrasiService,
        protected PdfSuratService $pdfSuratService
    ) {}

    private function prepareSnapshotData(int $idJenisSurat, int $idPenduduk, int $idWilayah): array
    {
        $jenisSurat = JenisSurat::findOrFail($idJenisSurat);
        $penduduk = Penduduk::withTrashed()->findOrFail($idPenduduk);
        $pengaturan = PengaturanDesa::where('id_wilayah', $idWilayah)->firstOrFail();

        return [
            'snapshot_nama_jenis_surat'      => $jenisSurat->nama_jenis_surat,
            'snapshot_data_penduduk'         => $penduduk->toArray(),
            'snapshot_nama_penandatangan'    => $pengaturan->nama_kepala_desa,
            'snapshot_jabatan_penandatangan' => 'Kepala Desa',
        ];
    }

    private function generateAndSavePdf(SuratTerbit $surat): string
    {
        // 1. Tentukan jenis PDF berdasarkan ketersediaan child data
        if ($surat->id_usaha) {
            $pdf = $this->pdfSuratService->generateSuratUsaha($surat);
        } elseif ($surat->id_kehilangan) {
            $pdf = $this->pdfSuratService->generateSuratKehilangan($surat);
        } elseif ($surat->id_kenal_lahir) {
            $pdf = $this->pdfSuratService->generateSuratKenalLahir($surat);
        // --- TAMBAHAN DIMULAI DI SINI ---
        } elseif ($surat->id_kematian) {
            $pdf = $this->pdfSuratService->generateSuratKematian($surat);
        } elseif (str_contains($surat->snapshot_nama_jenis_surat, 'Biodata')) {
            $pdf = $this->pdfSuratService->generateSuratBiodata($surat);
        // --- TAMBAHAN BERAKHIR DI SINI ---
        } else {
            $pdf = $this->pdfSuratService->generateSuratUmum($surat);
        }

        // 2. Siapkan nama file yang aman (replace '/' dari nomor surat menjadi '-')
        $safeNomor = str_replace('/', '-', $surat->nomor_registrasi);
        $fileName = sprintf('%s_%s.pdf', $safeNomor, time());
        
        // 3. Tentukan path direktori penyimpanan (misal: surat_terbit/2026/07)
        $tanggalTerbit = $surat->tanggal_terbit->format('Y/m');
        $filePath = "surat_terbit/{$tanggalTerbit}/{$fileName}";

        // 4. Simpan ke Storage Laravel (disk public agar mudah diakses)
        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }

    /**
     * Metode DRY untuk membuat record parent (surat_terbit).
     */
    private function createSuratParent(array $data, array $childData = []): SuratTerbit
    {
        // 1. Siapkan Snapshot
        $snapshotData = $this->prepareSnapshotData(
            $data['id_jenis_surat'],
            $data['id_penduduk'],
            $data['id_wilayah']
        );

        // 2. Generate Nomor Registrasi melalui Service
        $nomorRegistrasi = $this->nomorRegistrasiService->generate(
            $data['id_jenis_surat'],
            $data['tanggal_terbit']
        );

        // 3. Siapkan Array Insert Parent
        $parentData = [
            'id_jenis_surat'   => $data['id_jenis_surat'],
            'id_penduduk'      => $data['id_penduduk'],
            'id_wilayah'       => $data['id_wilayah'],
            'tanggal_terbit'   => $data['tanggal_terbit'],
            'nomor_registrasi' => $nomorRegistrasi,
            'file_pdf_path'    => null, // Diisi setelah PDF di-generate
            'status_surat'     => 'terbit',
        ];

        // 4. Insert Database
        $surat = SuratTerbit::create(array_merge($parentData, $snapshotData, $childData));

        // 5. Generate PDF & Save to Storage
        $pdfPath = $this->generateAndSavePdf($surat);

        // 6. Update Path File pada Database
        $surat->update(['file_pdf_path' => $pdfPath]);

        return $surat;
    }

    /**
     * Proses penyimpanan Surat Umum.
     */
    public function storeUmum(array $data): SuratTerbit
    {
        return DB::transaction(function () use ($data) {
            return $this->createSuratParent($data);
        });
    }

    /**
     * Proses penyimpanan Surat Keterangan Usaha.
     */
    public function storeUsaha(array $data): SuratTerbit
    {
        return DB::transaction(function () use ($data) {
            $dataUsaha = DataUsaha::create([
                'id_penduduk'     => $data['id_penduduk'],
                'jenis_usaha'     => $data['jenis_usaha'],
                'alamat_usaha'    => $data['alamat_usaha'],
                'tanggal_dicatat' => $data['tanggal_dicatat'],
            ]);

            return $this->createSuratParent($data, ['id_usaha' => $dataUsaha->id_usaha]);
        });
    }

    /**
     * Proses penyimpanan Surat Keterangan Kehilangan.
     */
    public function storeKehilangan(array $data): SuratTerbit
    {
        return DB::transaction(function () use ($data) {
            $dataKehilangan = DataKehilangan::create([
                'id_penduduk'             => $data['id_penduduk'],
                'id_jenis_dokumen_hilang' => $data['id_jenis_dokumen_hilang'],
                'nik_dokumen'             => $data['nik_dokumen'] ?? null,
                'tanggal_kehilangan'      => $data['tanggal_kehilangan'],
                'kronologi_kehilangan'    => $data['kronologi_kehilangan'],
                'lokasi_kehilangan'       => $data['lokasi_kehilangan'] ?? null,
                'tanggal_dicatat'         => $data['tanggal_dicatat'],
            ]);

            return $this->createSuratParent($data, ['id_kehilangan' => $dataKehilangan->id_kehilangan]);
        });
    }

    /**
     * Proses penyimpanan Surat Kenal Lahir.
     */
    public function storeKenalLahir(array $data): SuratTerbit
    {
        return DB::transaction(function () use ($data) {
            $kenalLahir = SuratKenalLahir::create([
                'id_penduduk'              => $data['id_penduduk'],
                'tempat_lahir_dilaporkan'  => $data['tempat_lahir_dilaporkan'],
                'tanggal_lahir_dilaporkan' => $data['tanggal_lahir_dilaporkan'],
                'nama_saksi'               => $data['nama_saksi'] ?? null,
                'keterangan_tambahan'      => $data['keterangan_tambahan'] ?? null,
                'tanggal_pelaporan'        => $data['tanggal_pelaporan'],
            ]);

            return $this->createSuratParent($data, ['id_kenal_lahir' => $kenalLahir->id_kenal_lahir]);
        });
    }

    /**
     * Menyimpan data Surat Keterangan Kematian.
     */
    public function storeKematian(array $data): SuratTerbit
    {
        return DB::transaction(function () use ($data) {
            $kematian = DataKematian::create([
                'id_penduduk'       => $data['id_penduduk'],
                'tanggal_kematian'  => $data['tanggal_kematian'],
                'penyebab_kematian' => $data['penyebab_kematian'],
            ]);

            return $this->createSuratParent($data, ['id_kematian' => $kematian->id_kematian,]);
         });
    }

    /**
     * Menyimpan data Surat Biodata Penduduk (F-1.21).
     */
    public function storeBiodata(array $data)
    {
        // Karena form ini murni hanya menarik snapshot data dari master penduduk
        // tanpa ada data tambahan di tabel spesifik (anak),
        // kita bisa langsung memanggil createSuratParent
        return $this->createSuratParent($data);
    }

    /**
     * Proses pembaruan status surat.
     */
    public function updateStatus(SuratTerbit $suratTerbit, array $data): SuratTerbit
    {
        $suratTerbit->update([
            'status_surat'          => $data['status_surat'],
            'keterangan_pembatalan' => $data['keterangan_pembatalan'] ?? null,
        ]);

        return $suratTerbit;
    }
}