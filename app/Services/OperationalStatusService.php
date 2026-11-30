<?php

namespace App\Services;

use App\Models\OperationalHour;
use App\Models\SiteSetting;

class OperationalStatusService
{
    /**
     * Hitung status operasional Puskesmas Cimanggung secara real-time berdasarkan WIB.
     *
     * @return array{
     *   is_open: bool,
     *   label: string,
     *   detail: string,
     *   is_ugd_24h: bool,
     *   today: OperationalHour|null,
     *   setting: SiteSetting
     * }
     */
    public function getStatus(): array
    {
        $now = now('Asia/Jakarta');
        $setting = SiteSetting::current();
        $today = OperationalHour::query()->where('hari_ke', $now->dayOfWeekIso)->first();

        if ($setting->status_override === 'FORCE_OPEN') {
            return [
                'is_open' => true,
                'label' => 'POLI SEDANG BUKA',
                'detail' => 'Pelayanan rawat jalan dibuka manual oleh petugas',
                'is_ugd_24h' => $today?->is_ugd_24h ?? true,
                'today' => $today,
                'setting' => $setting,
            ];
        }

        if ($setting->status_override === 'FORCE_CLOSED') {
            return [
                'is_open' => false,
                'label' => 'POLI TUTUP',
                'detail' => 'Pelayanan rawat jalan ditutup sementara • UGD 24 Jam tetap siaga',
                'is_ugd_24h' => $today?->is_ugd_24h ?? true,
                'today' => $today,
                'setting' => $setting,
            ];
        }

        if (! $today || $today->is_closed || $today->layanan_buka === '-' || $today->layanan_tutup === '-') {
            return [
                'is_open' => false,
                'label' => 'POLI TUTUP',
                'detail' => 'Hari libur / tutup rawat jalan • UGD & PONED siaga 24 Jam',
                'is_ugd_24h' => $today?->is_ugd_24h ?? true,
                'today' => $today,
                'setting' => $setting,
            ];
        }

        $currentTime = $now->format('H:i');
        $isOpen = $currentTime >= $today->loket_buka && $currentTime <= $today->layanan_tutup;

        return [
            'is_open' => $isOpen,
            'label' => $isOpen ? 'POLI SEDANG BUKA' : 'POLI TUTUP',
            'detail' => $isOpen
                ? "{$today->nama_hari} • Loket {$today->loket_buka}-{$today->loket_tutup} WIB • Poli {$today->layanan_buka}-{$today->layanan_tutup} WIB"
                : "Buka {$today->nama_hari} pukul {$today->loket_buka} - {$today->layanan_tutup} WIB • UGD 24 Jam",
            'is_ugd_24h' => $today->is_ugd_24h,
            'today' => $today,
            'setting' => $setting,
        ];
    }
}
