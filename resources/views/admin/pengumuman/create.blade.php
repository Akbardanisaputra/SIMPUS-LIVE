@extends('layouts.admin')

@section('title', 'Buat Pengumuman Baru')
@section('subtitle', 'Publikasikan informasi resmi ke halaman beranda dan papan pengumuman warga')

@section('content')
    <div class="card max-w-3xl p-6">
        <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="judul" class="label">Judul Pengumuman</label>
                <input id="judul" type="text" name="judul" value="{{ old('judul') }}" required class="input">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="kategori" class="label">Kategori</label>
                    <select id="kategori" name="kategori" required class="input">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('kategori') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="penulis" class="label">Penulis</label>
                    <input id="penulis" type="text" name="penulis" value="{{ old('penulis', auth()->user()->name) }}" class="input">
                </div>
            </div>

            <div>
                <label for="ringkasan" class="label">Ringkasan Singkat</label>
                <textarea id="ringkasan" name="ringkasan" rows="2" required class="input">{{ old('ringkasan') }}</textarea>
            </div>

            <div>
                <label for="isi" class="label">Isi Lengkap Pengumuman</label>
                <textarea id="isi" name="isi" rows="6" required class="input">{{ old('isi') }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned')) class="rounded border-slate-300 text-medical-600 focus:ring-medical-600">
                Sematkan di bagian teratas halaman publik
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Publikasikan</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
