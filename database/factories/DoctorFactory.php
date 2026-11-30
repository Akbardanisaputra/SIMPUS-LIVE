<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'poli_id' => Poli::factory(),
            'nama' => 'dr. '.fake()->name(),
            'nip' => fake()->numerify('1988#### ###### 1 00#'),
            'sip' => '446.1/SIP.'.fake()->numerify('###').'/Dinkes/2024',
            'spesialisasi' => 'Dokter Umum',
            'no_hp' => fake()->numerify('0812-####-####'),
            'is_active' => true,
        ];
    }
}
