<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'UPTD Puskesmas Cimanggung',
            'dinas' => 'Dinas Kesehatan Kabupaten Sumedang',
            'tagline' => 'Melayani Dengan Hati dan Senyuman untuk Masyarakat Cimanggung yang Sehat & Mandiri',
            'alamat' => 'Jl. Raya Parakanmuncang - Simpang No. 209, Desa Sindangpakuon, Kec. Cimanggung, Kab. Sumedang, Jawa Barat 45364',
            'telepon' => '(022) 7792-341',
            'telepon_darurat' => '0812-9587-4439',
            'whatsapp' => '6281295874439',
            'email' => 'puskesmascimanggung@gmail.com',
            'kepala_puskesmas' => 'dr. Hj. Heti Supriati, M.K.M.',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Puskesmas+Cimanggung+Sumedang',
            'status_override' => 'AUTO',
        ];
    }
}
