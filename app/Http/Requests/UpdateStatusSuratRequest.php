<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_surat'          => ['required', 'string', 'in:terbit,dibatalkan'],
            
            'keterangan_pembatalan' => ['nullable', 'string', 'max:255', 'required_if:status_surat,dibatalkan'],
        ];
    }
}