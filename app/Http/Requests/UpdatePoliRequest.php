<?php

namespace App\Http\Requests;

use App\Models\Poli;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePoliRequest extends FormRequest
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
        /** @var Poli $poli */
        $poli = $this->route('poli');

        return [
            'nama' => ['required', 'string', 'max:120'],
            'kode' => ['required', 'string', 'max:10', 'alpha_num', Rule::unique('polis', 'kode')->ignore($poli->id)],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'ikon' => ['nullable', 'string', 'max:50'],
            'kuota_per_hari' => ['required', 'integer', 'min:1', 'max:500'],
            'ruangan' => ['required', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
