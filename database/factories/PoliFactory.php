<?php

namespace Database\Factories;

use App\Models\Poli;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Poli>
 */
class PoliFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Poli '.fake()->unique()->word(),
            'kode' => strtoupper(fake()->unique()->lexify('???')),
            'deskripsi' => fake()->sentence(),
            'ikon' => '🩺',
            'kuota_per_hari' => 50,
            'ruangan' => 'Ruang 0'.fake()->numberBetween(1, 9),
            'is_active' => true,
        ];
    }
}
