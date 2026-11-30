<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->unique()->sentence(5);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul),
            'ringkasan' => fake()->sentence(12),
            'isi' => fake()->paragraphs(3, true),
            'kategori' => 'UMUM',
            'is_pinned' => false,
            'penulis' => 'Tim Promkes Puskesmas Cimanggung',
            'published_at' => now(),
        ];
    }
}
