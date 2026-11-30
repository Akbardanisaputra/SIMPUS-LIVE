<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /** @var array<int, string> */
    private const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function index(Request $request): View
    {
        $hari = $request->query('hari');
        $poliId = $request->query('poli_id');

        $schedules = Schedule::query()
            ->with(['doctor', 'poli'])
            ->when(! empty($hari), fn ($query) => $query->where('hari_ke', (int) $hari))
            ->when(! empty($poliId), fn ($query) => $query->where('poli_id', (int) $poliId))
            ->orderBy('hari_ke')
            ->orderBy('jam_mulai')
            ->paginate(15)
            ->withQueryString();

        $polis = Poli::query()->orderBy('nama')->get();
        $days = self::DAYS;

        return view('admin.jadwal.index', compact('schedules', 'polis', 'days', 'hari', 'poliId'));
    }

    public function create(): View
    {
        $doctors = Doctor::query()->with('poli')->aktif()->orderBy('nama')->get();
        $polis = Poli::query()->aktif()->orderBy('nama')->get();
        $days = self::DAYS;

        return view('admin.jadwal.create', compact('doctors', 'polis', 'days'));
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['nama_hari'] = self::DAYS[(int) $data['hari_ke']] ?? 'Senin';

        Schedule::create($data);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function edit(Schedule $jadwal): View
    {
        $doctors = Doctor::query()->with('poli')->orderBy('nama')->get();
        $polis = Poli::query()->orderBy('nama')->get();
        $days = self::DAYS;

        return view('admin.jadwal.edit', [
            'schedule' => $jadwal,
            'doctors' => $doctors,
            'polis' => $polis,
            'days' => $days,
        ]);
    }

    public function update(UpdateScheduleRequest $request, Schedule $jadwal): RedirectResponse
    {
        $data = $request->validated();
        $data['nama_hari'] = self::DAYS[(int) $data['hari_ke']] ?? 'Senin';

        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Schedule $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:HADIR,CUTI,TUGAS_LUAR,DIGANTIKAN'],
        ]);

        $jadwal->update(['status' => $validated['status']]);

        return back()->with('success', "Status kehadiran {$jadwal->doctor->nama} diubah menjadi {$validated['status']}.");
    }

    public function destroy(Schedule $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil dihapus.');
    }
}
