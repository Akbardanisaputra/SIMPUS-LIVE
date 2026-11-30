@extends('layouts.admin')

@section('title', 'Jadwal Dokter & 1-Click Status Switcher')
@section('subtitle', 'Atur jadwal praktik mingguan dan ubah status kehadiran dokter secara instan ke halaman publik')

@section('actions')
    <a href="{{ route('admin.jadwal.create') }}" class="btn-primary btn-sm sm:btn">➕ Tambah Jadwal</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4">
            <select name="hari" class="input sm:w-44">
                <option value="">Semua Hari</option>
                @foreach ($days as $num => $name)
                    <option value="{{ $num }}" @selected((string) $hari === (string) $num)>{{ $name }}</option>
                @endforeach
            </select>
            <select name="poli_id" class="input sm:w-48">
                <option value="">Semua Poli</option>
                @foreach ($polis as $p)
                    <option value="{{ $p->id }}" @selected((string) $poliId === (string) $p->id)>{{ $p->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm">Filter</button>
            @if (! empty($hari) || ! empty($poliId))
                <a href="{{ route('admin.jadwal.index') }}" class="btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Hari & Jam</th>
                        <th>Dokter / Bidan</th>
                        <th>Poli</th>
                        <th>Ubah Status Cepat (1-Klik)</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $sch)
                        <tr>
                            <td>
                                <p class="font-bold text-slate-900">{{ $sch->nama_hari }}</p>
                                <p class="text-xs text-slate-500">{{ $sch->jam_mulai }} - {{ $sch->jam_selesai }} WIB</p>
                            </td>
                            <td>
                                <p class="font-bold text-slate-900">{{ $sch->doctor->nama }}</p>
                                @if ($sch->catatan)
                                    <p class="text-[11px] text-slate-500">{{ $sch->catatan }}</p>
                                @endif
                            </td>
                            <td><span class="badge bg-medical-50 text-medical-800">{{ $sch->poli->nama }}</span></td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach (['HADIR' => 'Hadir', 'CUTI' => 'Cuti', 'TUGAS_LUAR' => 'Tugas Luar', 'DIGANTIKAN' => 'Pengganti'] as $val => $label)
                                        <form method="POST" action="{{ route('admin.jadwal.status', $sch) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $val }}">
                                            <button
                                                type="submit"
                                                class="rounded-lg px-2.5 py-1 text-[11px] font-bold transition {{ $sch->status === $val ? 'bg-medical-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-100' }}"
                                            >
                                                {{ $label }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.jadwal.edit', $sch) }}" class="btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.jadwal.destroy', $sch) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-slate-500">Belum ada jadwal praktik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($schedules->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $schedules->links() }}</div>
        @endif
    </div>
@endsection
