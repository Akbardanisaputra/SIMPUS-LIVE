@extends('layouts.admin')

@section('title', 'Tambah Jadwal Praktik')
@section('subtitle', 'Buat jadwal praktik baru untuk dokter atau bidan')

@section('content')
    <div class="card max-w-2xl p-6">
        <form method="POST" action="{{ route('admin.jadwal.store') }}" class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="doctor_id" class="label">Tenaga Medis</label>
                    <select id="doctor_id" name="doctor_id" required class="input">
                        <option value="">-- Pilih Dokter / Bidan --</option>
                        @foreach ($doctors as $doc)
                            <option value="{{ $doc->id }}" @selected((string) old('doctor_id') === (string) $doc->id)>{{ $doc->nama }} ({{ $doc->poli->kode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="poli_id" class="label">Unit Poli</label>
                    <select id="poli_id" name="poli_id" required class="input">
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $p)
                            <option value="{{ $p->id }}" @selected((string) old('poli_id') === (string) $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="hari_ke" class="label">Hari Praktik</label>
                    <select id="hari_ke" name="hari_ke" required class="input">
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}" @selected((string) old('hari_ke') === (string) $num)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jam_mulai" class="label">Jam Mulai</label>
                    <input id="jam_mulai" type="text" name="jam_mulai" value="{{ old('jam_mulai', '08:00') }}" required class="input">
                </div>
                <div>
                    <label for="jam_selesai" class="label">Jam Selesai</label>
                    <input id="jam_selesai" type="text" name="jam_selesai" value="{{ old('jam_selesai', '13:00') }}" required class="input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="status" class="label">Status Awal</label>
                    <select id="status" name="status" required class="input">
                        <option value="HADIR">HADIR</option>
                        <option value="CUTI">CUTI</option>
                        <option value="TUGAS_LUAR">TUGAS_LUAR</option>
                        <option value="DIGANTIKAN">DIGANTIKAN</option>
                    </select>
                </div>
                <div>
                    <label for="catatan" class="label">Catatan (Opsional)</label>
                    <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" class="input" placeholder="Misal: Pemeriksaan ANC & USG">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Jadwal</button>
                <a href="{{ route('admin.jadwal.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
