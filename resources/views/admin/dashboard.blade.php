@extends('layouts.admin')

@section('title', 'Dashboard Operasional')
@section('subtitle', 'Ringkasan antrean pasien, kehadiran dokter, dan status layanan hari ini')

@section('actions')
    <a href="{{ route('admin.antrean.index') }}" class="btn-primary btn-sm sm:btn">🎫 Kelola Antrean Live</a>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Antrean Hari Ini</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-medical-700">{{ $metrics['antrean_hari_ini'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $metrics['poli_aktif'] }} unit poli aktif</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pasien Menunggu</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-amber-600">{{ $metrics['menunggu'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $metrics['dipanggil'] }} sedang dipanggil</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai Dilayani</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-slate-900">{{ $metrics['selesai'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Kunjungan tuntas hari ini</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Tenaga Medis & Info</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-medical-600">{{ $metrics['dokter_aktif'] }} Nakes</p>
            <p class="mt-1 text-xs text-slate-500">{{ $metrics['jadwal_hari_ini'] }} jadwal hari ini • {{ $metrics['pengumuman'] }} pengumuman</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <!-- Antrean Terbaru -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">🎫 Antrean Pasien Terbaru</h2>
                    <p class="text-xs text-slate-500">Pendaftar kunjungan hari ini ({{ now('Asia/Jakarta')->format('d M Y') }})</p>
                </div>
                <a href="{{ route('admin.antrean.index') }}" class="text-xs font-bold text-medical-700 hover:underline">Kelola Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pasien</th>
                            <th>Poli</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antreanTerbaru as $trx)
                            <tr>
                                <td class="font-display font-bold text-medical-700">{{ $trx->nomor_antrean }}</td>
                                <td>
                                    <p class="font-semibold text-slate-900">{{ $trx->nama_pasien }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $trx->jenis_pasien }}</p>
                                </td>
                                <td class="text-xs">{{ $trx->poli->nama }}</td>
                                <td><span class="badge bg-medical-100 text-medical-800">{{ $trx->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-xs text-slate-500">Belum ada pendaftar antrean hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Jadwal Praktik Hari Ini -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">🗓️ Jadwal Dokter Hari Ini</h2>
                    <p class="text-xs text-slate-500">Ubah status kehadiran 1-klik di menu Jadwal Dokter</p>
                </div>
                <a href="{{ route('admin.jadwal.index') }}" class="text-xs font-bold text-medical-700 hover:underline">Atur Jadwal →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Dokter / Bidan</th>
                            <th>Poli</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwalHariIni as $sch)
                            <tr>
                                <td class="font-semibold text-slate-900">{{ $sch->doctor->nama }}</td>
                                <td class="text-xs">{{ $sch->poli->nama }}</td>
                                <td class="text-xs">{{ $sch->jam_mulai }} - {{ $sch->jam_selesai }}</td>
                                <td>
                                    @if ($sch->status === 'HADIR')
                                        <span class="badge bg-medical-100 text-medical-800">HADIR</span>
                                    @elseif ($sch->status === 'CUTI')
                                        <span class="badge bg-red-100 text-red-700">CUTI</span>
                                    @elseif ($sch->status === 'TUGAS_LUAR')
                                        <span class="badge bg-amber-100 text-amber-800">TUGAS LUAR</span>
                                    @else
                                        <span class="badge bg-sky-100 text-sky-800">DIGANTIKAN</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-xs text-slate-500">Tidak ada jadwal poli hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
