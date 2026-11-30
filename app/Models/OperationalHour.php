<?php

namespace App\Models;

use Database\Factories\OperationalHourFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperationalHour extends Model
{
    /** @use HasFactory<OperationalHourFactory> */
    use HasFactory;

    protected $fillable = [
        'hari_ke',
        'nama_hari',
        'loket_buka',
        'loket_tutup',
        'layanan_buka',
        'layanan_tutup',
        'is_closed',
        'is_ugd_24h',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hari_ke' => 'integer',
            'is_closed' => 'boolean',
            'is_ugd_24h' => 'boolean',
        ];
    }
}
