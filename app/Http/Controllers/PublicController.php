<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Doctor;
use App\Models\OperationalHour;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Models\Schedule;
use App\Services\OperationalStatusService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(
        private OperationalStatusService $statusService
    ) {}

    public function home(): View
    {
        $status = $this->statusService->getStatus();
        $setting = $status['setting'];

        $polis = Poli::query()
            ->withCount('doctors')
            ->aktif()
            ->orderBy('id')
            ->get();

        $announcements = Announcement::query()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $today = now('Asia/Jakarta')->toDateString();

        $stats = [
            'total_poli' => $polis->count(),
            'total_dokter' => Doctor::query()->aktif()->count(),
            'antrean_hari_ini' => QueueTicket::query()->whereDate('tanggal_kunjungan', $today)->count(),
            'sedang_menunggu' => QueueTicket::query()
                ->whereDate('tanggal_kunjungan', $today)
                ->whereIn('status', ['MENUNGGU', 'DIPANGGIL'])
                ->count(),
        ];

        return view('welcome', compact('status', 'setting', 'polis', 'announcements', 'stats'));
    }

    public function jadwal(Request $request): View
    {
        $status = $this->statusService->getStatus();
        $hari = $request->query('hari');
        $poliId = $request->query('poli_id');
        $search = trim((string) $request->query('q', ''));

        $schedules = Schedule::query()
            ->with(['doctor', 'poli'])
            ->when(! empty($hari), fn ($query) => $query->where('hari_ke', (int) $hari))
            ->when(! empty($poliId), fn ($query) => $query->where('poli_id', (int) $poliId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('doctor', function ($q) use ($search): void {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('spesialisasi', 'like', "%{$search}%");
                });
            })
            ->orderBy('hari_ke')
            ->orderBy('jam_mulai')
            ->get();

        $polis = Poli::query()->aktif()->orderBy('nama')->get();
        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        return view('public.jadwal', compact('status', 'schedules', 'polis', 'days', 'hari', 'poliId', 'search'));
    }

    public function alurLayanan(): View
    {
        $status = $this->statusService->getStatus();
        $hours = OperationalHour::query()->orderBy('hari_ke')->get();

        return view('public.alur-layanan', compact('status', 'hours'));
    }

    public function pengumuman(Request $request): View
    {
        $status = $this->statusService->getStatus();
        $kategori = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $announcements = Announcement::query()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%");
            })
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = ['CKG', 'POSYANDU', 'VAKSINASI', 'DARURAT', 'JADWAL', 'EDUKASI', 'UMUM'];

        return view('public.pengumuman.index', compact('status', 'announcements', 'categories', 'kategori', 'search'));
    }

    public function pengumumanDetail(Announcement $announcement): View
    {
        $status = $this->statusService->getStatus();

        $others = Announcement::query()
            ->where('id', '!=', $announcement->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.pengumuman.show', compact('status', 'announcement', 'others'));
    }

    public function kontak(): View
    {
        $status = $this->statusService->getStatus();
        $setting = $status['setting'];
        $desaBinaan = config('puskesmas.desa_binaan', []);
        $mapsEmbed = config('puskesmas.maps_embed');

        return view('public.kontak', compact('status', 'setting', 'desaBinaan', 'mapsEmbed'));
    }
}
