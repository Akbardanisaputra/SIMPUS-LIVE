<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:200'],
            'ringkasan' => ['required', 'string', 'max:600'],
            'isi' => ['required', 'string'],
            'kategori' => ['required', 'in:UMUM,VAKSINASI,POSYANDU,JADWAL,DARURAT,EDUKASI,CKG'],
            'is_pinned' => ['nullable', 'boolean'],
            'penulis' => ['nullable', 'string', 'max:120'],
        ];
    }
}
