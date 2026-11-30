<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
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
            'poli_id' => ['required', 'exists:polis,id'],
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:50'],
            'sip' => ['nullable', 'string', 'max:80'],
            'spesialisasi' => ['required', 'string', 'max:120'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
