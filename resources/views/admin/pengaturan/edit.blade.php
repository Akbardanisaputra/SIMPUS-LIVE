@extends('layouts.admin')

@section('title', 'Profil & Pengaturan Status Puskesmas')
@section('subtitle', 'Kelola identitas resmi UPTD Puskesmas Cimanggung dan override status buka/tutup')

@section('content')
    <div class="card max-w-3xl p-6">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama" class="label">Nama Puskesmas</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $setting->nama) }}" required class="input">
                </div>
                <div>
                    <label for="dinas" class="label">Instansi Induk / Dinas</label>
                    <input id="dinas" type="text" name="dinas" value="{{ old('dinas', $setting->dinas) }}" required class="input">
                </div>
            </div>

            <div>
                <label for="tagline" class="label">Motto / Tagline</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" required class="input">
            </div>

            <div>
                <label for="alamat" class="label">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2" required class="input">{{ old('alamat', $setting->alamat) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="telepon" class="label">Telepon Kantor</label>
                    <input id="telepon" type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}" required class="input">
                </div>
                <div>
                    <label for="telepon_darurat" class="label">Hotline UGD 24 Jam</label>
                    <input id="telepon_darurat" type="text" name="telepon_darurat" value="{{ old('telepon_darurat', $setting->telepon_darurat) }}" required class="input">
                </div>
                <div>
                    <label for="whatsapp" class="label">Nomor WA (Format 628...)</label>
                    <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" required class="input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="label">Email Resmi</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $setting->email) }}" required class="input">
                </div>
                <div>
                    <label for="kepala_puskesmas" class="label">Kepala Puskesmas</label>
                    <input id="kepala_puskesmas" type="text" name="kepala_puskesmas" value="{{ old('kepala_puskesmas', $setting->kepala_puskesmas) }}" required class="input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="maps_url" class="label">Link Google Maps</label>
                    <input id="maps_url" type="url" name="maps_url" value="{{ old('maps_url', $setting->maps_url) }}" class="input">
                </div>
                <div>
                    <label for="status_override" class="label">Mode Status Operasional</label>
                    <select id="status_override" name="status_override" required class="input">
                        <option value="AUTO" @selected(old('status_override', $setting->status_override) === 'AUTO')>Otomatis Sesuai Jam WIB</option>
                        <option value="FORCE_OPEN" @selected(old('status_override', $setting->status_override) === 'FORCE_OPEN')>Paksa BUKA</option>
                        <option value="FORCE_CLOSED" @selected(old('status_override', $setting->status_override) === 'FORCE_CLOSED')>Paksa TUTUP</option>
                    </select>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection
