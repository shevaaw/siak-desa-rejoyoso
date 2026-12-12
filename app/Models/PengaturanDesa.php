<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengaturanDesa extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_desa';

    protected $primaryKey = 'id_pengaturan';

    protected $fillable = [
        'id_wilayah',
        'nama_desa_resmi',
        'alamat_kantor_desa',
        'nama_kepala_desa',
        'nama_sekretaris_desa',
        'logo_desa',
        'kontak_kantor',
        'konten_halaman_publik',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'konten_halaman_publik' => 'array',
        ];
    }

    public function wilayahAdministratif(): BelongsTo
    {
        return $this->belongsTo(WilayahAdministratif::class, 'id_wilayah', 'id_wilayah');
    }

    public function jenisSurats(): HasMany
    {
        return $this->hasMany(JenisSurat::class, 'id_pengaturan', 'id_pengaturan');
    }
}