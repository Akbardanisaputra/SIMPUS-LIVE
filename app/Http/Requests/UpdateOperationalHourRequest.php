<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOperationalHourRequest extends FormRequest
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
            'loket_buka' => ['required', 'string', 'max:10'],
            'loket_tutup' => ['required', 'string', 'max:10'],
            'layanan_buka' => ['required', 'string', 'max:10'],
            'layanan_tutup' => ['required', 'string', 'max:10'],
            'is_closed' => ['nullable', 'boolean'],
            'is_ugd_24h' => ['nullable', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
