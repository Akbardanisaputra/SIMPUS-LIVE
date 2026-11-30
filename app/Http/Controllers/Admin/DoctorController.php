<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $poliId = $request->query('poli_id');

        $doctors = Doctor::query()
            ->with('poli')
            ->withCount('schedules')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('spesialisasi', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            })
            ->when(! empty($poliId), fn ($query) => $query->where('poli_id', (int) $poliId))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $polis = Poli::query()->orderBy('nama')->get();

        return view('admin.dokter.index', compact('doctors', 'polis', 'search', 'poliId'));
    }

    public function create(): View
    {
        $polis = Poli::query()->aktif()->orderBy('nama')->get();

        return view('admin.dokter.create', compact('polis'));
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Doctor::create($data);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data tenaga medis berhasil ditambahkan.');
    }

    public function edit(Doctor $dokter): View
    {
        $polis = Poli::query()->orderBy('nama')->get();

        return view('admin.dokter.edit', ['doctor' => $dokter, 'polis' => $polis]);
    }

    public function update(UpdateDoctorRequest $request, Doctor $dokter): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $dokter->update($data);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data tenaga medis berhasil diperbarui.');
    }

    public function destroy(Doctor $dokter): RedirectResponse
    {
        $dokter->delete();

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data tenaga medis dan jadwal terkait berhasil dihapus.');
    }
}
