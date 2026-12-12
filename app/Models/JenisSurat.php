<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';

    protected $primaryKey = 'id_jenis_surat';

    protected $fillable = [
        'id_pengaturan',
        'nama_jenis_surat',
        'kode_klasifikasi',
        'pola_penandatangan',
        'template_field_config',
        'status_aktif',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'template_field_config' => 'array',
            'status_aktif' => 'boolean',
        ];
    }

    public function pengaturanDesa(): BelongsTo
    {
        return $this->belongsTo(PengaturanDesa::class, 'id_pengaturan', 'id_pengaturan');
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_jenis_surat', 'id_jenis_surat');
    }
}