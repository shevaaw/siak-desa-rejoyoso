<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pendudukId = $this->route('penduduk')?->id;

        return [
            'jenis_pendaftaran' => [
                'required',
                Rule::in(['pendataan_awal', 'lahir', 'pindah_masuk']),
            ],

            'kartu_keluarga_id' => [
                'required',
                'exists:kartu_keluargas,id',
            ],

            'nik' => [
                'required',
                'digits:16',
                Rule::unique('penduduks', 'nik')
                    ->ignore($pendudukId)
                    ->whereNull('deleted_at'),
            ],

            'no_kk' => [
                'nullable',
                'digits:16',
            ],

            'nama_lengkap' => [
                'required',
                'string',
                'max:100',
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-Laki', 'Perempuan']),
            ],

            'tempat_lahir' => [
                'required',
                'string',
                'max:50',
            ],

            'tanggal_lahir' => [
                'required',
                'date',
                'before:today',
            ],

            'agama' => [
                'required',
                Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya']),
            ],

            'status_perkawinan' => [
                'required',
                Rule::in(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati']),
            ],

            'pekerjaan' => [
                'nullable',
                'string',
                'max:50',
            ],

            'pendidikan_terakhir' => [
                'nullable',
                Rule::in(['Tidak/Belum Sekolah', 'SD', 'SMP', 'SMA', 'D1-D3', 'D4/S1', 'S2', 'S3']),
            ],

            'golongan_darah' => [
                'nullable',
                Rule::in(['A', 'B', 'AB', 'O', 'Tidak Tahu']),
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'rt' => [
                'required',
                'regex:/^\d{3}$/',
            ],

            'rw' => [
                'required',
                'regex:/^\d{3}$/',
            ],

            'dusun' => [
                'nullable',
                'string',
                'max:50',
            ],

            'status_hubungan_keluarga' => [
                'required',
                Rule::in(['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Menantu', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Lainnya']),
            ],

            'kewarganegaraan' => [
                'required',
                Rule::in(['WNI', 'WNA']),
            ],

            'status_penduduk' => [
                'required',
                Rule::in(['Tetap', 'Pindah', 'Meninggal']),
            ],

            'nama_ayah' => [
                'nullable',
                'string',
                'max:100',
            ],

            'nama_ibu' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_pendaftaran.required' => 'Tujuan pendaftaran wajib dipilih.',
            'kartu_keluarga_id.required' => 'Kartu Keluarga wajib dipilih.',
            'kartu_keluarga_id.exists' => 'Kartu Keluarga yang dipilih tidak valid.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari 16 digit angka.',
            'rt.regex' => 'Format RT harus 3 digit. Contoh: 001.',
            'rw.regex' => 'Format RW harus 3 digit. Contoh: 001.',
        ];
    }
}