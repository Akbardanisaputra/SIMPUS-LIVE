@extends('layouts.admin')

@section('title', 'Edit Tenaga Medis')
@section('subtitle', 'Perbarui profil ' . $doctor->nama)

@section('content')
    <div class="card max-w-2xl p-6">
        <form method="POST" action="{{ route('admin.dokter.update', $doctor) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama" class="label">Nama Lengkap & Gelar</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $doctor->nama) }}" required class="input">
                </div>
                <div>
                    <label for="poli_id" class="label">Unit Poli</label>
                    <select id="poli_id" name="poli_id" required class="input">
                        @foreach ($polis as $p)
                            <option value="{{ $p->id }}" @selected((string) old('poli_id', $doctor->poli_id) === (string) $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="spesialisasi" class="label">Jabatan / Spesialisasi</label>
                    <input id="spesialisasi" type="text" name="spesialisasi" value="{{ old('spesialisasi', $doctor->spesialisasi) }}" required class="input">
                </div>
                <div>
                    <label for="no_hp" class="label">No. HP</label>
                    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $doctor->no_hp) }}" class="input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nip" class="label">NIP (Opsional)</label>
                    <input id="nip" type="text" name="nip" value="{{ old('nip', $doctor->nip) }}" class="input">
                </div>
                <div>
                    <label for="sip" class="label">Nomor SIP / SIPB (Opsional)</label>
                    <input id="sip" type="text" name="sip" value="{{ old('sip', $doctor->sip) }}" class="input">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $doctor->is_active)) class="rounded border-slate-300 text-medical-600 focus:ring-medical-600">
                Status Tenaga Medis Aktif
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui Data</button>
                <a href="{{ route('admin.dokter.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
