<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
        'dinas',
        'tagline',
        'alamat',
        'telepon',
        'telepon_darurat',
        'whatsapp',
        'email',
        'kepala_puskesmas',
        'maps_url',
        'status_override',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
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
        ]);
    }
}
