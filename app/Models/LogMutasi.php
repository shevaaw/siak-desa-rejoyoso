<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogMutasi extends Model
{
    use HasFactory;

    protected $table = 'log_mutasi';
    
    protected $primaryKey = 'id_mutasi';

    protected $fillable = [
        'id_penduduk',
        'jenis_mutasi',
        'id_status_kependudukan_sebelum',
        'id_status_kependudukan_sesudah',
        'tanggal_peristiwa',
        'tanggal_dicatat',
        'keterangan',
        'id_kk_tujuan',
        'id_sebab_kematian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_peristiwa' => 'date',
            'tanggal_dicatat' => 'date',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk');
    }

    public function kartuKeluargaTujuan(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'id_kk_tujuan');
    }
}