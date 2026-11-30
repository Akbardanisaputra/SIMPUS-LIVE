<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:150'],
            'dinas' => ['required', 'string', 'max:150'],
            'tagline' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:500'],
            'telepon' => ['required', 'string', 'max:30'],
            'telepon_darurat' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:120'],
            'kepala_puskesmas' => ['required', 'string', 'max:150'],
            'maps_url' => ['nullable', 'url', 'max:255'],
            'status_override' => ['required', 'in:AUTO,FORCE_OPEN,FORCE_CLOSED'],
        ];
    }
}
