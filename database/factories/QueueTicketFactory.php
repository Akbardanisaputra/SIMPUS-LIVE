<?php

namespace Database\Factories;

use App\Models\Poli;
use App\Models\QueueTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QueueTicket>
 */
class QueueTicketFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_antrean' => 'UMM-'.str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'nik' => fake()->numerify('3211############'),
            'nama_pasien' => fake()->name(),
            'tanggal_lahir' => fake()->date('Y-m-d', '-15 years'),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'no_hp' => fake()->numerify('0812########'),
            'alamat' => fake()->address(),
            'poli_id' => Poli::factory(),
            'user_id' => null,
            'tanggal_kunjungan' => now()->toDateString(),
            'jenis_pasien' => 'BPJS',
            'no_bpjs' => fake()->numerify('000##########'),
            'keluhan' => 'Demam dan batuk ringan',
            'status' => 'MENUNGGU',
            'called_at' => null,
            'completed_at' => null,
        ];
    }
}
