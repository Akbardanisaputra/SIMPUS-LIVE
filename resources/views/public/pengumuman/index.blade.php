@extends('layouts.public')

@section('title', 'Pengumuman & Edukasi Kesehatan — ' . $status['setting']->nama)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="badge bg-medical-100 text-medical-800">Informasi Publik Puskesmas</span>
                <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Pengumuman & Edukasi Kesehatan</h1>
            </div>

            <form method="GET" action="{{ route('pengumuman.index') }}" class="flex gap-2">
                @if ($kategori !== '')
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari pengumuman..." class="input w-64">
                <button type="submit" class="btn-primary btn-sm">Cari</button>
            </form>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('pengumuman.index') }}" class="badge px-3 py-1.5 text-xs {{ $kategori === '' ? 'bg-medical-600 text-white' : 'border border-slate-200 bg-white text-slate-700' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('pengumuman.index', ['kategori' => $cat]) }}" class="badge px-3 py-1.5 text-xs {{ $kategori === $cat ? 'bg-medical-600 text-white' : 'border border-slate-200 bg-white text-slate-700' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($announcements as $ann)
                <article class="card flex flex-col justify-between p-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="badge bg-medical-100 text-medical-800">{{ $ann->kategori }}</span>
                            @if ($ann->is_pinned)
                                <span class="badge bg-amber-100 text-amber-800">📌 Disematkan</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">
                            <a href="{{ route('pengumuman.show', $ann->slug) }}" class="hover:text-medical-700">{{ $ann->judul }}</a>
                        </h2>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $ann->ringkasan }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <span>{{ $ann->published_at->format('d M Y') }}</span>
                        <a href="{{ route('pengumuman.show', $ann->slug) }}" class="font-bold text-medical-700 hover:underline">Selengkapnya →</a>
                    </div>
                </article>
            @empty
                <div class="card col-span-3 p-10 text-center text-sm text-slate-500">Belum ada pengumuman yang sesuai.</div>
            @endforelse
        </div>

        @if ($announcements->hasPages())
            <div class="mt-6">{{ $announcements->links() }}</div>
        @endif
    </div>
@endsection
