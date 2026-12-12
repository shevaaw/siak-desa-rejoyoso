<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KartuKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kartuKeluargaId = $this->route('kartu_keluarga')?->id;

        return [
            'no_kk' => [
                'required',
                'numeric',
                'digits:16',
                Rule::unique('kartu_keluargas', 'no_kk')->ignore($kartuKeluargaId)->whereNull('deleted_at'),
            ],
            'kepala_keluarga_nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'rt' => ['required', 'regex:/^\d{3}$/'],
            'rw' => ['required', 'regex:/^\d{3}$/'],
            'dusun' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_kk.numeric' => 'Nomor KK hanya boleh berisi angka.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari 16 digit angka.',
            'no_kk.unique' => 'Nomor KK ini sudah terdaftar.',
            'rt.regex' => 'Format RT harus 3 digit, contoh: 001.',
            'rw.regex' => 'Format RW harus 3 digit, contoh: 001.',
        ];
    }
}