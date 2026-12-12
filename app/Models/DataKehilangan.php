<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataKehilangan extends Model
{
    use HasFactory;

    protected $table = 'data_kehilangan';

    protected $primaryKey = 'id_kehilangan';

    protected $fillable = [
        'id_penduduk',
        'id_jenis_dokumen_hilang',
        'nik_dokumen',
        'tanggal_kehilangan',
        'kronologi_kehilangan',
        'lokasi_kehilangan',
        'tanggal_dicatat',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kehilangan' => 'date',
            'tanggal_dicatat' => 'date',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id')->withTrashed();
    }

    public function referensiJenisDokumenHilang(): BelongsTo
    {
        return $this->belongsTo(ReferensiJenisDokumenHilang::class, 'id_jenis_dokumen_hilang', 'id_jenis_dokumen_hilang');
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_kehilangan', 'id_kehilangan');
    }
}