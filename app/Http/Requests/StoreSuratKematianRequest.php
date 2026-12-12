<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratKematianRequest extends FormRequest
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

            'tanggal_kematian'  => ['required', 'date'],
            'penyebab_kematian' => ['required', 'string', 'max:150'],
        ];
    }
}