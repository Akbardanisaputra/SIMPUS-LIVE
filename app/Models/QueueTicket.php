<?php

namespace App\Models;

use Database\Factories\QueueTicketFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueTicket extends Model
{
    /** @use HasFactory<QueueTicketFactory> */
    use HasFactory;

    protected $fillable = [
        'nomor_antrean',
        'nik',
        'nama_pasien',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'poli_id',
        'user_id',
        'tanggal_kunjungan',
        'jenis_pasien',
        'no_bpjs',
        'keluhan',
        'status',
        'called_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_kunjungan' => 'date',
            'called_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
