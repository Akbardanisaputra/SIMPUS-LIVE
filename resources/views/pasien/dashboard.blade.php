@extends('layouts.public')

@section('title', 'Dashboard Pasien — ' . $status['setting']->nama)

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 space-y-6">
        <div class="card flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="badge bg-medical-100 text-medical-800">Akun Pasien Terdaftar</span>
                <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Halo, {{ auth()->user()->name }}!</h1>
                <p class="mt-1 text-sm text-slate-600">Anda masuk sebagai pasien. Pantau tiket antrean online atau daftar kunjungan poli baru.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('antrean.index') }}" class="btn-primary btn-sm">🎫 Daftar Antrean Baru</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline btn-sm">Keluar</button>
                </form>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-bold text-slate-900">Riwayat Tiket Antrean Anda</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Nomor Antrean</th>
                            <th>Poli</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="font-display font-bold text-medical-700">{{ $ticket->nomor_antrean }}</td>
                                <td>{{ $ticket->poli->nama }}</td>
                                <td>{{ $ticket->tanggal_kunjungan->format('d M Y') }}</td>
                                <td><span class="badge bg-medical-100 text-medical-800">{{ $ticket->status }}</span></td>
                                <td class="text-right">
                                    <a href="{{ route('antrean.tiket', $ticket) }}" class="btn-outline btn-sm">Lihat Tiket</a>
                                    <a href="{{ route('antrean.pdf', $ticket) }}" class="btn-primary btn-sm">PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">Belum ada riwayat pendaftaran antrean menggunakan akun ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
