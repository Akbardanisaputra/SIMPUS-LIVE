<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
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
            'doctor_id' => ['required', 'exists:doctors,id'],
            'poli_id' => ['required', 'exists:polis,id'],
            'hari_ke' => ['required', 'integer', 'between:1,7'],
            'jam_mulai' => ['required', 'string', 'max:10'],
            'jam_selesai' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:HADIR,CUTI,TUGAS_LUAR,DIGANTIKAN'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
