@extends('layouts.public')

@section('title', $announcement->judul)

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <a href="{{ route('pengumuman.index') }}" class="text-xs font-bold text-medical-700 hover:underline">← Kembali ke Daftar Pengumuman</a>

        <article class="card mt-4 p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge bg-medical-100 text-medical-800">{{ $announcement->kategori }}</span>
                <span class="text-xs text-slate-500">{{ $announcement->published_at->format('d F Y') }} • Oleh {{ $announcement->penulis }}</span>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-4xl">{{ $announcement->judul }}</h1>
            <p class="mt-4 rounded-xl bg-medical-50 p-4 text-sm font-medium text-medical-900">{{ $announcement->ringkasan }}</p>

            <div class="mt-6 space-y-4 text-sm leading-relaxed text-slate-700">
                {!! nl2br(e($announcement->isi)) !!}
            </div>
        </article>
    </div>
@endsection
