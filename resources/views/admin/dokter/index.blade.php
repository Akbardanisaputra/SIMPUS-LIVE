@extends('layouts.admin')

@section('title', 'Data Tenaga Medis')
@section('subtitle', 'Kelola daftar dokter umum, dokter gigi, dan bidan Puskesmas Cimanggung')

@section('actions')
    <a href="{{ route('admin.dokter.create') }}" class="btn-primary btn-sm sm:btn">➕ Tambah Tenaga Medis</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.dokter.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-1 flex-wrap gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama dokter, NIP, spesialisasi..." class="input sm:w-64">
                <select name="poli_id" class="input sm:w-48">
                    <option value="">Semua Unit Poli</option>
                    @foreach ($polis as $p)
                        <option value="{{ $p->id }}" @selected((string) $poliId === (string) $p->id)>{{ $p->nama }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary btn-sm">Cari</button>
                @if ($search !== '' || ! empty($poliId))
                    <a href="{{ route('admin.dokter.index') }}" class="btn-outline btn-sm">Reset</a>
                @endif
            </div>
            <p class="text-xs font-semibold text-slate-500">Total: {{ $doctors->total() }} nakes</p>
        </form>

        <div class="overflow-x-auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama Dokter / Bidan</th>
                        <th>Unit Poli</th>
                        <th>NIP / SIP</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($doctors as $doc)
                        <tr>
                            <td>
                                <p class="font-bold text-slate-900">{{ $doc->nama }}</p>
                                <p class="text-xs text-medical-700">{{ $doc->spesialisasi }}</p>
                            </td>
                            <td><span class="badge bg-medical-50 text-medical-800">{{ $doc->poli->nama }}</span></td>
                            <td class="text-xs text-slate-600">
                                <div>NIP: {{ $doc->nip ?: '-' }}</div>
                                <div>SIP: {{ $doc->sip ?: '-' }}</div>
                            </td>
                            <td><span class="badge bg-slate-100 text-slate-700">{{ $doc->schedules_count }} jadwal</span></td>
                            <td>
                                @if ($doc->is_active)
                                    <span class="badge bg-medical-100 text-medical-800">Aktif</span>
                                @else
                                    <span class="badge bg-slate-200 text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.dokter.edit', $doc) }}" class="btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.dokter.destroy', $doc) }}" class="inline" onsubmit="return confirm('Hapus data {{ $doc->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-slate-500">Belum ada data tenaga medis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($doctors->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $doctors->links() }}</div>
        @endif
    </div>
@endsection
