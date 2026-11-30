@extends('layouts.public')

@section('title', 'Pendaftaran Antrean Online — ' . $status['setting']->nama)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6" x-data="{ jenisPasien: '{{ old('jenis_pasien', 'BPJS') }}' }">
        <div class="mb-6">
            <span class="badge bg-medical-100 text-medical-800">Pendaftaran Mandiri Tanpa Antre Subuh</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Antrean Online Poli</h1>
            <p class="mt-1 text-sm text-slate-600">Isi data pasien untuk mendapatkan nomor antrean digital dan struk PDF, atau cek status tiket Anda.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Form Daftar Antrean -->
            <div class="card p-6 sm:p-8 lg:col-span-7">
                <h2 class="text-xl font-bold text-slate-900">Formulir Pendaftaran Antrean</h2>
                <p class="mt-1 text-xs text-slate-500">Pastikan NIK (16 digit) dan nomor WhatsApp aktif diisi dengan benar.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <p class="font-bold">Gagal membuat antrean:</p>
                        <ul class="mt-1 list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('antrean.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nik" class="label">NIK (16 Digit)</label>
                            <input id="nik" type="text" name="nik" maxlength="16" value="{{ old('nik') }}" required class="input" placeholder="321104xxxxxxxxxx">
                        </div>
                        <div>
                            <label for="nama_pasien" class="label">Nama Lengkap Pasien</label>
                            <input id="nama_pasien" type="text" name="nama_pasien" value="{{ old('nama_pasien') }}" required class="input" placeholder="Sesuai KTP / KK">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="jenis_kelamin" class="label">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required class="input">
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="label">Tanggal Lahir</label>
                            <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="input">
                        </div>
                        <div>
                            <label for="no_hp" class="label">No. WhatsApp</label>
                            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required class="input" placeholder="0812xxxxxxxx">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="poli_id" class="label">Poli Tujuan</label>
                            <select id="poli_id" name="poli_id" required class="input">
                                <option value="">-- Pilih Unit Poli --</option>
                                @foreach ($polis as $poli)
                                    <option value="{{ $poli->id }}" @selected((string) old('poli_id') === (string) $poli->id)>
                                        {{ $poli->nama }} (Terisi {{ $poli->antrean_hari_ini }}/{{ $poli->kuota_per_hari }} hari ini)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tanggal_kunjungan" class="label">Tanggal Kunjungan</label>
                            <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" min="{{ $today }}" value="{{ old('tanggal_kunjungan', $today) }}" required class="input">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="jenis_pasien" class="label">Jenis Pembiayaan</label>
                            <select id="jenis_pasien" name="jenis_pasien" x-model="jenisPasien" required class="input">
                                <option value="BPJS">BPJS Kesehatan / KIS</option>
                                <option value="UMUM">Pasien Umum</option>
                            </select>
                        </div>
                        <div x-show="jenisPasien === 'BPJS'" x-cloak>
                            <label for="no_bpjs" class="label">Nomor Kartu BPJS / KIS</label>
                            <input id="no_bpjs" type="text" name="no_bpjs" value="{{ old('no_bpjs') }}" class="input" placeholder="000xxxxxxxxxx">
                        </div>
                    </div>

                    <div>
                        <label for="alamat" class="label">Alamat Domisili</label>
                        <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" class="input" placeholder="Desa / RT / RW, Kec. Cimanggung">
                    </div>

                    <div>
                        <label for="keluhan" class="label">Keluhan Singkat</label>
                        <textarea id="keluhan" name="keluhan" rows="2" class="input" placeholder="Contoh: Demam sejak 2 hari yang lalu">{{ old('keluhan') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full">🎫 Ambil Nomor Antrean Sekarang</button>
                </form>
            </div>

            <!-- Cek Status Tiket & Info Kuota -->
            <div class="space-y-6 lg:col-span-5">
                <div class="card p-6">
                    <h2 class="text-lg font-bold text-slate-900">🔍 Cek Status Antrean Saya</h2>
                    <p class="mt-1 text-xs text-slate-500">Masukkan NIK (16 digit), Nomor Antrean (misal: <code>UMM-002</code>), atau Nama Pasien.</p>

                    <form method="GET" action="{{ route('antrean.index') }}" class="mt-4 flex gap-2">
                        <input type="text" name="cek" value="{{ $cek }}" placeholder="UMM-002 atau NIK..." class="input">
                        <button type="submit" class="btn-primary shrink-0">Cek</button>
                    </form>

                    @if ($cek !== '')
                        <div class="mt-4 space-y-2.5">
                            @forelse ($searchResults as $res)
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-display text-base font-extrabold text-medical-700">{{ $res->nomor_antrean }}</span>
                                        <span class="badge bg-medical-100 text-medical-800">{{ $res->status }}</span>
                                    </div>
                                    <p class="mt-1 font-bold text-slate-900">{{ $res->nama_pasien }}</p>
                                    <p class="text-slate-500">{{ $res->poli->nama }} • {{ $res->tanggal_kunjungan->format('d M Y') }}</p>
                                    <a href="{{ route('antrean.tiket', $res) }}" class="mt-2 inline-block font-bold text-medical-700 hover:underline">Lihat Tiket & Download PDF →</a>
                                </div>
                            @empty
                                <p class="rounded-xl bg-amber-50 p-3 text-xs font-semibold text-amber-800">Tiket antrean dengan kata kunci "{{ $cek }}" belum ditemukan.</p>
                            @endforelse
                        </div>
                    @endif
                </div>

                <div class="card p-6">
                    <h3 class="text-base font-bold text-slate-900">📊 Kuota Poli Hari Ini ({{ now('Asia/Jakarta')->format('d M Y') }})</h3>
                    <div class="mt-3 space-y-2.5">
                        @foreach ($polis as $p)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3.5 py-2.5 text-xs">
                                <span class="font-semibold text-slate-800">{{ $p->ikon }} {{ $p->nama }}</span>
                                <span class="badge bg-medical-100 text-medical-800">{{ $p->antrean_hari_ini }} / {{ $p->kuota_per_hari }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
