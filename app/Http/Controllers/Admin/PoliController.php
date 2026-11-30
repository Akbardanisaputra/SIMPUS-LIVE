<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePoliRequest;
use App\Http\Requests\UpdatePoliRequest;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(): View
    {
        $polis = Poli::query()
            ->withCount(['doctors', 'queueTickets'])
            ->orderBy('id')
            ->paginate(12);

        return view('admin.poli.index', compact('polis'));
    }

    public function create(): View
    {
        return view('admin.poli.create');
    }

    public function store(StorePoliRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper($data['kode']);
        $data['ikon'] = trim((string) ($data['ikon'] ?? '')) ?: '🩺';
        $data['is_active'] = $request->boolean('is_active', true);

        Poli::create($data);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Unit Poli berhasil ditambahkan.');
    }

    public function edit(Poli $poli): View
    {
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(UpdatePoliRequest $request, Poli $poli): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper($data['kode']);
        $data['ikon'] = trim((string) ($data['ikon'] ?? '')) ?: '🩺';
        $data['is_active'] = $request->boolean('is_active');

        $poli->update($data);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Data Unit Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        if ($poli->doctors()->exists() || $poli->queueTickets()->exists()) {
            return back()->with('error', 'Unit Poli tidak dapat dihapus karena masih memiliki dokter atau riwayat antrean pasien.');
        }

        $poli->delete();

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Unit Poli berhasil dihapus.');
    }
}
