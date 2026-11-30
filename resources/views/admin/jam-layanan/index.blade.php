@extends('layouts.admin')

@section('title', 'Pengaturan Jam Operasional')
@section('subtitle', 'Atur jam buka loket dan pelayanan poli Senin s/d Minggu (mempengaruhi indikator Buka/Tutup otomatis)')

@section('content')
    <div class="space-y-4">
        @foreach ($hours as $hour)
            <form method="POST" action="{{ route('admin.jam-layanan.update', $hour) }}" class="card p-5">
                @csrf
                @method('PUT')
                <div class="grid items-end gap-3 lg:grid-cols-12">
                    <div class="lg:col-span-2">
                        <p class="font-display text-base font-extrabold text-slate-900">{{ $hour->nama_hari }}</p>
                        <label class="mt-1 flex items-center gap-1.5 text-xs font-semibold text-red-600">
                            <input type="checkbox" name="is_closed" value="1" @checked($hour->is_closed)>
                            Poli Tutup
                        </label>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="label">Loket Buka</label>
                        <input type="text" name="loket_buka" value="{{ $hour->loket_buka }}" required class="input">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="label">Loket Tutup</label>
                        <input type="text" name="loket_tutup" value="{{ $hour->loket_tutup }}" required class="input">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="label">Poli Buka</label>
                        <input type="text" name="layanan_buka" value="{{ $hour->layanan_buka }}" required class="input">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="label">Poli Tutup</label>
                        <input type="text" name="layanan_tutup" value="{{ $hour->layanan_tutup }}" required class="input">
                    </div>
                    <div class="lg:col-span-2 flex items-center justify-end gap-2">
                        <input type="hidden" name="is_ugd_24h" value="1">
                        <button type="submit" class="btn-primary btn-sm w-full">Simpan</button>
                    </div>
                </div>
                <div class="mt-3">
                    <input type="text" name="catatan" value="{{ $hour->catatan }}" placeholder="Catatan pelayanan..." class="input text-xs">
                </div>
            </form>
        @endforeach
    </div>
@endsection
