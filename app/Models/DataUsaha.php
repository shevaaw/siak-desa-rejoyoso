<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataUsaha extends Model
{
    use HasFactory;

    protected $table = 'data_usaha';

    protected $primaryKey = 'id_usaha';

    protected $fillable = [
        'id_penduduk',
        'jenis_usaha',
        'alamat_usaha',
        'status_usaha',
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
            'tanggal_dicatat' => 'date',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id')->withTrashed();
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_usaha', 'id_usaha');
    }
}