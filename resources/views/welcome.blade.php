@extends('layouts.public')

@section('title', $setting->nama . ' — Layanan Kesehatan Masyarakat')

@section('content')
    <!-- Hero Banner -->
    <section class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 sm:pt-12">
        <div class="card overflow-hidden p-6 sm:p-10">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($status['is_open'])
                            <span class="badge bg-medical-100 text-medical-800">
                                <span class="h-2 w-2 rounded-full bg-medical-500"></span>
                                {{ $status['label'] }}
                            </span>
                        @else
                            <span class="badge bg-red-100 text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                {{ $status['label'] }}
                            </span>
                        @endif
                        <span class="badge bg-red-50 text-red-700">🚑 UGD &amp; PONED Siaga 24 Jam</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-extrabold leading-tight text-slate-900 sm:text-5xl">
                        Layanan Kesehatan Terpadu <span class="text-medical-600">{{ $setting->nama }}</span>
                    </h1>

                    <p class="mt-3 text-sm font-medium text-medical-700">{{ $status['detail'] }}</p>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ $setting->tagline }}. Daftar antrean poli secara online dari rumah, cek jadwal kehadiran dokter real-time, dan pantau informasi program kesehatan warga Kecamatan Cimanggung.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('antrean.index') }}" class="btn-primary">
                            🎫 Daftar Antrean Online
                        </a>
                        <a href="{{ route('jadwal') }}" class="btn-outline">
                            🗓️ Cek Jadwal Dokter
                        </a>
                    </div>

                    <!-- Live Stats from MySQL -->
                    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Unit Poli</p>
                            <p class="mt-1 font-display text-2xl font-extrabold text-medical-700">{{ $stats['total_poli'] }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tenaga Medis</p>
                            <p class="mt-1 font-display text-2xl font-extrabold text-slate-900">{{ $stats['total_dokter'] }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Antrean Hari Ini</p>
                            <p class="mt-1 font-display text-2xl font-extrabold text-medical-600">{{ $stats['antrean_hari_ini'] }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dalam Antrean</p>
                            <p class="mt-1 font-display text-2xl font-extrabold text-amber-600">{{ $stats['sedang_menunggu'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-card">
                        <img
                            src="{{ asset('images/gedung-puskesmas-cimanggung.jpg') }}"
                            alt="Gedung {{ $setting->nama }}"
                            class="h-72 w-full object-cover sm:h-80"
                        >
                        <div class="bg-white p-4">
                            <p class="text-xs font-bold text-medical-700">Kepala Puskesmas: {{ $setting->kepala_puskesmas }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $setting->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Unit Layanan Poli -->
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">Unit Pelayanan Terpadu</h2>
                <p class="mt-1 text-sm text-slate-600">Seluruh poli aktif di {{ $setting->nama }} yang dapat dipilih pada pendaftaran antrean online.</p>
            </div>
            <a href="{{ route('antrean.index') }}" class="text-sm font-bold text-medical-700 hover:underline">Ambil Nomor Antrean →</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($polis as $poli)
                <div class="card flex flex-col justify-between p-5 transition hover:-translate-y-0.5 hover:shadow-card">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-medical-50 text-2xl">
                                {{ $poli->ikon }}
                            </span>
                            <span class="badge bg-slate-100 text-slate-700">{{ $poli->kode }} • {{ $poli->ruangan }}</span>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $poli->nama }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $poli->deskripsi }}</p>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                        <span class="font-semibold text-medical-700">{{ $poli->doctors_count }} Nakes</span>
                        <span class="text-slate-500">Kuota {{ $poli->kuota_per_hari }}/hari</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Alur Ringkas Berobat -->
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <div class="card p-6 sm:p-8">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Alur Berobat Pasien Rawat Jalan</h2>
                    <p class="mt-1 text-sm text-slate-600">4 langkah mudah menggunakan layanan antrean online Puskesmas Cimanggung.</p>
                </div>
                <a href="{{ route('alur-layanan') }}" class="btn-outline btn-sm">Lihat Jam &amp; Syarat Lengkap</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="badge bg-medical-600 text-white">Langkah 1</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Daftar Antrean Online</h3>
                    <p class="mt-1 text-xs text-slate-600">Isi NIK, pilih poli tujuan &amp; tanggal kunjungan untuk mendapatkan tiket antrean PDF.</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="badge bg-medical-600 text-white">Langkah 2</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Verifikasi di Loket</h3>
                    <p class="mt-1 text-xs text-slate-600">Tunjukkan kode tiket digital &amp; KTP / Kartu BPJS saat tiba di loket pendaftaran.</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="badge bg-medical-600 text-white">Langkah 3</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Pemeriksaan di Poli</h3>
                    <p class="mt-1 text-xs text-slate-600">Tunggu panggilan nomor antrean di ruang tunggu poli sesuai jadwal dokter.</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="badge bg-medical-600 text-white">Langkah 4</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Farmasi / Pengambilan Obat</h3>
                    <p class="mt-1 text-xs text-slate-600">Ambil obat sesuai resep dokter di ruang farmasi atau lakukan rujukan jika diperlukan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengumuman Terbaru -->
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Pengumuman &amp; Program Kesehatan</h2>
                <p class="mt-1 text-sm text-slate-600">Informasi resmi CKG, jadwal Posyandu desa binaan, dan siaga kesehatan.</p>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="text-sm font-bold text-medical-700 hover:underline">Semua Pengumuman →</a>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($announcements as $ann)
                <article class="card flex flex-col justify-between p-5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="badge bg-medical-100 text-medical-800">{{ $ann->kategori }}</span>
                            @if ($ann->is_pinned)
                                <span class="badge bg-amber-100 text-amber-800">📌 Disematkan</span>
                            @endif
                        </div>
                        <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900">
                            <a href="{{ route('pengumuman.show', $ann->slug) }}" class="hover:text-medical-700">{{ $ann->judul }}</a>
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $ann->ringkasan }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <span>{{ $ann->published_at->format('d M Y') }}</span>
                        <a href="{{ route('pengumuman.show', $ann->slug) }}" class="font-bold text-medical-700 hover:underline">Baca →</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
