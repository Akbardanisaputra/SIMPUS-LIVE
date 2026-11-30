@extends('layouts.admin')

@section('title', 'Tambah Unit Poli')
@section('subtitle', 'Tambahkan layanan poli baru Puskesmas Cimanggung')

@section('content')
    <div class="card max-w-2xl p-6">
        <form method="POST" action="{{ route('admin.poli.store') }}" class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="kode" class="label">Kode Poli</label>
                    <input id="kode" type="text" name="kode" value="{{ old('kode') }}" required class="input" placeholder="LNS">
                </div>
                <div class="sm:col-span-2">
                    <label for="nama" class="label">Nama Unit Poli</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required class="input" placeholder="Poli Lansia">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="ikon" class="label">Ikon Emoji</label>
                    <input id="ikon" type="text" name="ikon" value="{{ old('ikon', '🩺') }}" class="input">
                </div>
                <div>
                    <label for="ruangan" class="label">Ruangan</label>
                    <input id="ruangan" type="text" name="ruangan" value="{{ old('ruangan', 'Ruang 07') }}" required class="input">
                </div>
                <div>
                    <label for="kuota_per_hari" class="label">Kuota / Hari</label>
                    <input id="kuota_per_hari" type="number" min="1" name="kuota_per_hari" value="{{ old('kuota_per_hari', 40) }}" required class="input">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="label">Deskripsi Pelayanan</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required class="input">{{ old('deskripsi') }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-slate-300 text-medical-600 focus:ring-medical-600">
                Unit Poli Aktif
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Poli</button>
                <a href="{{ route('admin.poli.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
