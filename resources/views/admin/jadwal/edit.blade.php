@extends('layouts.admin')

@section('title', 'Edit Jadwal Praktik')
@section('subtitle', 'Perbarui jadwal ' . $schedule->doctor->nama)

@section('content')
    <div class="card max-w-2xl p-6">
        <form method="POST" action="{{ route('admin.jadwal.update', $schedule) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="doctor_id" class="label">Tenaga Medis</label>
                    <select id="doctor_id" name="doctor_id" required class="input">
                        @foreach ($doctors as $doc)
                            <option value="{{ $doc->id }}" @selected((string) old('doctor_id', $schedule->doctor_id) === (string) $doc->id)>{{ $doc->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="poli_id" class="label">Unit Poli</label>
                    <select id="poli_id" name="poli_id" required class="input">
                        @foreach ($polis as $p)
                            <option value="{{ $p->id }}" @selected((string) old('poli_id', $schedule->poli_id) === (string) $p->id)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="hari_ke" class="label">Hari Praktik</label>
                    <select id="hari_ke" name="hari_ke" required class="input">
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}" @selected((string) old('hari_ke', $schedule->hari_ke) === (string) $num)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jam_mulai" class="label">Jam Mulai</label>
                    <input id="jam_mulai" type="text" name="jam_mulai" value="{{ old('jam_mulai', $schedule->jam_mulai) }}" required class="input">
                </div>
                <div>
                    <label for="jam_selesai" class="label">Jam Selesai</label>
                    <input id="jam_selesai" type="text" name="jam_selesai" value="{{ old('jam_selesai', $schedule->jam_selesai) }}" required class="input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="status" class="label">Status Kehadiran</label>
                    <select id="status" name="status" required class="input">
                        @foreach (['HADIR', 'CUTI', 'TUGAS_LUAR', 'DIGANTIKAN'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $schedule->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="catatan" class="label">Catatan (Opsional)</label>
                    <input id="catatan" type="text" name="catatan" value="{{ old('catatan', $schedule->catatan) }}" class="input">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui Jadwal</button>
                <a href="{{ route('admin.jadwal.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
