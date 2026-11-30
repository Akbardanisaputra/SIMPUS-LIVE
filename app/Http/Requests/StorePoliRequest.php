<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePoliRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'kode' => ['required', 'string', 'max:10', 'alpha_num', 'unique:polis,kode'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'ikon' => ['nullable', 'string', 'max:50'],
            'kuota_per_hari' => ['required', 'integer', 'min:1', 'max:500'],
            'ruangan' => ['required', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
