<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratUmumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_jenis_surat' => ['required', 'integer', 'exists:jenis_surat,id_jenis_surat'],
            'id_penduduk'    => ['required', 'integer', 'exists:penduduks,id'], // Mengacu pada revisi migration
            'id_wilayah'     => ['required', 'integer', 'exists:wilayah_administratif,id_wilayah'],
            
            'tanggal_terbit' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_penduduk.exists' => 'Data penduduk tidak ditemukan dalam sistem.',
        ];
    }
}