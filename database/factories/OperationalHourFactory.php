<?php

namespace Database\Factories;

use App\Models\OperationalHour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OperationalHour>
 */
class OperationalHourFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hari_ke' => fake()->unique()->numberBetween(1, 7),
            'nama_hari' => 'Senin',
            'loket_buka' => '07:30',
            'loket_tutup' => '11:30',
            'layanan_buka' => '08:00',
            'layanan_tutup' => '14:00',
            'is_closed' => false,
            'is_ugd_24h' => true,
            'catatan' => 'Pelayanan reguler',
        ];
    }
}
