<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratUsahaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_jenis_surat'  => ['required', 'integer', 'exists:jenis_surat,id_jenis_surat'],
            'id_penduduk'     => ['required', 'integer', 'exists:penduduks,id'],
            'id_wilayah'      => ['required', 'integer', 'exists:wilayah_administratif,id_wilayah'],
            'tanggal_terbit'  => ['required', 'date'],

            'jenis_usaha'     => ['required', 'string', 'max:150'],
            'alamat_usaha'    => ['required', 'string', 'max:255'],
            'tanggal_dicatat' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_penduduk.required'     => 'Pemohon (Penduduk) wajib dipilih.',
            'jenis_usaha.required'     => 'Jenis usaha wajib diisi.',
            'jenis_usaha.max'          => 'Jenis usaha maksimal 150 karakter.',
            'alamat_usaha.required'    => 'Alamat tempat usaha wajib diisi.',
            'tanggal_dicatat.required' => 'Tanggal pencatatan usaha wajib diisi.',
        ];
    }
}