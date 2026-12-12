<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReferensiJenisDokumenHilang extends Model
{
    use HasFactory;

    protected $table = 'referensi_jenis_dokumen_hilang';

    protected $primaryKey = 'id_jenis_dokumen_hilang';

    protected $fillable = [
        'nama_dokumen',
        'urutan_tampil',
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
            'urutan_tampil' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function dataKehilangans(): HasMany
    {
        return $this->hasMany(DataKehilangan::class, 'id_jenis_dokumen_hilang', 'id_jenis_dokumen_hilang');
    }
}