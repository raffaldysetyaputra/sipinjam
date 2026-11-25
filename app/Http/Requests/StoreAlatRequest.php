<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
        
            'kode'    => ['required', 'string', 'max:20', 'unique:alats,kode,' . optional($this->route('alat'))->id],
            'nama'    => ['required', 'string', 'max:100'],
            'stok'    => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:baik,rusak ringan,rusak berat'],
        ];
    }
}