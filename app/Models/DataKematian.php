<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataKematian extends Model
{
    use HasFactory;

    protected $table = 'data_kematian';

    protected $primaryKey = 'id_kematian';

    protected $fillable = [
        'id_penduduk',
        'tanggal_kematian',
        'penyebab_kematian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kematian' => 'date',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id')->withTrashed();
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_kematian', 'id_kematian');
    }
}