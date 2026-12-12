<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WilayahAdministratif extends Model
{
    use HasFactory;

    protected $table = 'wilayah_administratif';

    protected $primaryKey = 'id_wilayah';

    protected $fillable = [
        'kode_provinsi',
        'kode_kabupaten',
        'kode_kecamatan',
        'kode_desa',
        'nama_provinsi',
        'nama_kabupaten',
        'nama_kecamatan',
        'nama_desa',
    ];

    public function pengaturanDesa(): HasOne
    {
        return $this->hasOne(PengaturanDesa::class, 'id_wilayah', 'id_wilayah');
    }

    public function suratTerbits(): HasMany
    {
        return $this->hasMany(SuratTerbit::class, 'id_wilayah', 'id_wilayah');
    }
}