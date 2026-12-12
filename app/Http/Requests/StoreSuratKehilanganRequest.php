<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratKehilanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_jenis_surat' => ['required', 'integer', 'exists:jenis_surat,id_jenis_surat'],
            'id_penduduk'    => ['required', 'integer', 'exists:penduduks,id'],
            'id_wilayah'     => ['required', 'integer', 'exists:wilayah_administratif,id_wilayah'],
            'tanggal_terbit' => ['required', 'date'],

            'id_jenis_dokumen_hilang' => ['required', 'integer', 'exists:referensi_jenis_dokumen_hilang,id_jenis_dokumen_hilang'],
            'nik_dokumen'          => ['nullable', 'string', 'max:16'], // CHAR(16) nullable
            'tanggal_kehilangan'   => ['required', 'date'],
            'kronologi_kehilangan' => ['required', 'string'],           // TEXT
            'lokasi_kehilangan'    => ['nullable', 'string', 'max:255'], // VARCHAR(255) nullable
            'tanggal_dicatat'      => ['required', 'date'],
        ];
    }
}