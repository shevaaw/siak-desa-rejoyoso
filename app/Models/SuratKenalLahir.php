<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratKenalLahir extends Model
{
    use HasFactory;

    protected $table = 'surat_kenal_lahir';

    protected $primaryKey = 'id_kenal_lahir';

    protected $fillable = [
        'id_penduduk',
        'tempat_lahir_dilaporkan',
        'tanggal_lahir_dilaporkan',
        'nama_saksi',
        'keterangan_tambahan',
        'tanggal_pelaporan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir_dilaporkan' => 'date',
            'tanggal_pelaporan' => 'date',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id')->withTrashed();
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_kenal_lahir', 'id_kenal_lahir');
    }
}