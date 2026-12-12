<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratKenalLahirRequest extends FormRequest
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

            'tempat_lahir_dilaporkan'  => ['required', 'string', 'max:100'],
            'tanggal_lahir_dilaporkan' => ['required', 'date'],
            'nama_saksi'               => ['nullable', 'string', 'max:100'], 
            'keterangan_tambahan'      => ['nullable', 'string'],            
            'tanggal_pelaporan'        => ['required', 'date'],
        ];
    }
}