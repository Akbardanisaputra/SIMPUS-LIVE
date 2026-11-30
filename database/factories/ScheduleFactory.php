<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'poli_id' => Poli::factory(),
            'hari_ke' => 1,
            'nama_hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '13:00',
            'status' => 'HADIR',
            'catatan' => 'Pelayanan reguler',
        ];
    }
}
