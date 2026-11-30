@extends('layouts.public')

@section('title', 'Jadwal Dokter & Poli — ' . $status['setting']->nama)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="mb-6">
            <span class="badge bg-medical-100 text-medical-800">Update Real-Time dari Sistem Admin</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Jadwal Dokter &amp; Tenaga Medis</h1>
            <p class="mt-1 text-sm text-slate-600">Filter berdasarkan hari praktik, unit poli, atau cari nama dokter / spesialisasi.</p>
        </div>

        <form method="GET" action="{{ route('jadwal') }}" class="card mb-6 p-4">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama dokter atau spesialisasi..." class="input">
                </div>
                <div class="lg:col-span-3">
                    <select name="hari" class="input">
                        <option value="">Semua Hari (Senin - Minggu)</option>
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}" @selected((string) $hari === (string) $num)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <select name="poli_id" class="input">
                        <option value="">Semua Unit Poli</option>
                        @foreach ($polis as $p)
                            <option value="{{ $p->id }}" @selected((string) $poliId === (string) $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 lg:col-span-2">
                    <button type="submit" class="btn-primary flex-1">Filter</button>
                    @if (! empty($hari) || ! empty($poliId) || $search !== '')
                        <a href="{{ route('jadwal') }}" class="btn-outline">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if ($schedules->isEmpty())
            <div class="card p-10 text-center">
                <p class="text-lg font-bold text-slate-800">Jadwal tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">Ubah filter hari atau unit poli untuk melihat jadwal praktik lainnya.</p>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($schedules as $sch)
                    <div class="card flex flex-col justify-between p-5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="badge bg-medical-50 text-medical-800">{{ $sch->poli->ikon }} {{ $sch->poli->nama }}</span>
                                @if ($sch->status === 'HADIR')
                                    <span class="badge bg-medical-100 text-medical-800">● Hadir Sesuai Jadwal</span>
                                @elseif ($sch->status === 'CUTI')
                                    <span class="badge bg-red-100 text-red-700">● Sedang Cuti</span>
                                @elseif ($sch->status === 'TUGAS_LUAR')
                                    <span class="badge bg-amber-100 text-amber-800">● Dinas Luar / Posyandu</span>
                                @else
                                    <span class="badge bg-sky-100 text-sky-800">● Dokter Pengganti</span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $sch->doctor->nama }}</h3>
                            <p class="text-xs font-semibold text-medical-700">{{ $sch->doctor->spesialisasi }}</p>
                            @if ($sch->doctor->sip)
                                <p class="mt-1 text-[11px] text-slate-400">SIP: {{ $sch->doctor->sip }}</p>
                            @endif
                        </div>

                        <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Hari &amp; Jam</span>
                                <span class="font-bold text-slate-800">{{ $sch->nama_hari }}, {{ $sch->jam_mulai }} - {{ $sch->jam_selesai }} WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Ruangan</span>
                                <span class="font-semibold text-slate-700">{{ $sch->poli->ruangan }}</span>
                            </div>
                            @if ($sch->catatan)
                                <p class="pt-1 text-slate-500">Catatan: {{ $sch->catatan }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
