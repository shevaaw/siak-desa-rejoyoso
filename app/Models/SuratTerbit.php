<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratTerbit extends Model
{
    use HasFactory;

    protected $table = 'surat_terbit';

    protected $primaryKey = 'id_surat';

    protected $fillable = [
        'nomor_registrasi',
        'id_jenis_surat',
        'id_penduduk',
        'id_wilayah',
        'id_usaha',
        'id_kehilangan',
        'id_kenal_lahir',
        'id_kematian',
        'snapshot_nama_penandatangan',
        'snapshot_jabatan_penandatangan',
        'snapshot_nama_jenis_surat',
        'snapshot_data_penduduk',
        'tanggal_terbit',
        'status_surat',
        'keterangan_pembatalan',
        'file_pdf_path',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'snapshot_data_penduduk' => 'array',
            'tanggal_terbit' => 'date',
        ];
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'id_jenis_surat', 'id_jenis_surat');
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id')->withTrashed();
    }

    public function wilayahAdministratif(): BelongsTo
    {
        return $this->belongsTo(WilayahAdministratif::class, 'id_wilayah', 'id_wilayah');
    }

    public function dataUsaha(): BelongsTo
    {
        return $this->belongsTo(DataUsaha::class, 'id_usaha', 'id_usaha');
    }

    public function dataKehilangan(): BelongsTo
    {
        return $this->belongsTo(DataKehilangan::class, 'id_kehilangan', 'id_kehilangan');
    }

    public function suratKenalLahir(): BelongsTo
    {
        return $this->belongsTo(SuratKenalLahir::class, 'id_kenal_lahir', 'id_kenal_lahir');
    }
    
    public function dataKematian(): BelongsTo
    {
        return $this->belongsTo(DataKematian::class, 'id_kematian', 'id_kematian');
    }
}