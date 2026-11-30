<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Models\Schedule;
use App\Services\OperationalStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private OperationalStatusService $statusService
    ) {}

    public function entry(): RedirectResponse|View
    {
        if (Auth::user()?->hasAnyRole(['admin', 'staff'])) {
            return redirect()->route('admin.dashboard');
        }

        $status = $this->statusService->getStatus();
        $tickets = QueueTicket::query()
            ->with('poli')
            ->where('user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();

        return view('pasien.dashboard', compact('tickets', 'status'));
    }

    public function index(): View
    {
        $today = now('Asia/Jakarta')->toDateString();
        $dayOfWeek = now('Asia/Jakarta')->dayOfWeekIso;
        $status = $this->statusService->getStatus();

        $metrics = [
            'antrean_hari_ini' => QueueTicket::query()->whereDate('tanggal_kunjungan', $today)->count(),
            'menunggu' => QueueTicket::query()->whereDate('tanggal_kunjungan', $today)->where('status', 'MENUNGGU')->count(),
            'dipanggil' => QueueTicket::query()->whereDate('tanggal_kunjungan', $today)->where('status', 'DIPANGGIL')->count(),
            'selesai' => QueueTicket::query()->whereDate('tanggal_kunjungan', $today)->where('status', 'SELESAI')->count(),
            'dokter_aktif' => Doctor::query()->aktif()->count(),
            'poli_aktif' => Poli::query()->aktif()->count(),
            'pengumuman' => Announcement::query()->count(),
            'jadwal_hari_ini' => Schedule::query()->where('hari_ke', $dayOfWeek)->count(),
        ];

        $antreanTerbaru = QueueTicket::query()
            ->with('poli')
            ->whereDate('tanggal_kunjungan', $today)
            ->latest()
            ->limit(6)
            ->get();

        $jadwalHariIni = Schedule::query()
            ->with(['doctor', 'poli'])
            ->where('hari_ke', $dayOfWeek)
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.dashboard', compact('status', 'metrics', 'antreanTerbaru', 'jadwalHariIni'));
    }
}
