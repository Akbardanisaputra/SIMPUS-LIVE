@extends('layouts.public')

@section('title', 'Jam Operasional & Alur Pelayanan — ' . $status['setting']->nama)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 space-y-8">
        <div>
            <span class="badge bg-medical-100 text-medical-800">Informasi Resmi Puskesmas</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Jam Kerja &amp; Alur Pelayanan</h1>
            <p class="mt-1 text-sm text-slate-600">Rincian jam buka loket pendaftaran, pelayanan poli rawat jalan, serta persyaratan berkas pasien.</p>
        </div>

        <!-- Tabel Jam Operasional -->
        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-bold text-slate-900">Jadwal Jam Operasional Mingguan (WIB)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam Loket Pendaftaran</th>
                            <th>Jam Pelayanan Poli</th>
                            <th>UGD &amp; PONED</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hours as $hour)
                            <tr>
                                <td class="font-bold text-slate-900">{{ $hour->nama_hari }}</td>
                                <td>
                                    @if ($hour->is_closed)
                                        <span class="badge bg-red-100 text-red-700">Tutup</span>
                                    @else
                                        <span class="font-semibold">{{ $hour->loket_buka }} - {{ $hour->loket_tutup }} WIB</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($hour->is_closed)
                                        <span class="badge bg-red-100 text-red-700">Poli Rawat Jalan Tutup</span>
                                    @else
                                        <span class="font-semibold text-medical-700">{{ $hour->layanan_buka }} - {{ $hour->layanan_tutup }} WIB</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($hour->is_ugd_24h)
                                        <span class="badge bg-medical-100 text-medical-800">Siaga 24 Jam</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="text-xs text-slate-600">{{ $hour->catatan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Syarat Pendaftaran -->
        <div class="grid gap-5 md:grid-cols-3">
            <div class="card p-6">
                <span class="badge bg-medical-100 text-medical-800">Pasien BPJS / KIS</span>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Persyaratan BPJS Kesehatan</h3>
                <ul class="mt-3 space-y-2 text-xs text-slate-600">
                    <li>• KTP asli / KK (bagi anak yang belum punya KTP).</li>
                    <li>• Kartu BPJS Kesehatan / KIS aktif (Faskes TK I Puskesmas Cimanggung).</li>
                    <li>• Tiket antrean online (jika mendaftar melalui web ini).</li>
                </ul>
            </div>

            <div class="card p-6">
                <span class="badge bg-slate-100 text-slate-800">Pasien Umum</span>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Persyaratan Pasien Umum</h3>
                <ul class="mt-3 space-y-2 text-xs text-slate-600">
                    <li>• KTP / Identitas diri yang masih berlaku.</li>
                    <li>• Retribusi pelayanan sesuai Perda Kabupaten Sumedang.</li>
                    <li>• Gratis pemeriksaan khusus program Cek Kesehatan Gratis (CKG) bagi warga Cimanggung.</li>
                </ul>
            </div>

            <div class="card p-6">
                <span class="badge bg-pink-100 text-pink-800">Pasien KIA / Anak</span>
                <h3 class="mt-3 text-lg font-bold text-slate-900">Persyaratan Poli KIA &amp; Imunisasi</h3>
                <ul class="mt-3 space-y-2 text-xs text-slate-600">
                    <li>• Wajib membawa Buku KIA (Buku Pink) ibu &amp; anak.</li>
                    <li>• KTP &amp; Kartu BPJS / KIS.</li>
                    <li>• Riwayat imunisasi sebelumnya (khusus balita).</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
