<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQueueTicketRequest extends FormRequest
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
            'nik' => ['required', 'regex:/^\d{16}$/'],
            'nama_pasien' => ['required', 'string', 'min:3', 'max:150'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['required', 'string', 'min:9', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'poli_id' => ['required', 'exists:polis,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jenis_pasien' => ['required', 'in:BPJS,UMUM'],
            'no_bpjs' => ['nullable', 'required_if:jenis_pasien,BPJS', 'string', 'max:30'],
            'keluhan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik.regex' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'no_bpjs.required_if' => 'Nomor kartu BPJS / KIS wajib diisi untuk pasien BPJS.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
        ];
    }
}
