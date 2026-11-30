@extends('layouts.admin')

@section('title', 'Pengumuman & Edukasi Kesehatan')
@section('subtitle', 'Kelola informasi program CKG, Posyandu, vaksinasi, dan siaga UGD warga')

@section('actions')
    <a href="{{ route('admin.pengumuman.create') }}" class="btn-primary btn-sm sm:btn">➕ Buat Pengumuman</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="flex flex-wrap gap-2 border-b border-slate-200 p-4">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul pengumuman..." class="input sm:w-64">
            <select name="kategori" class="input sm:w-44">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Judul Pengumuman</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Sematkan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $ann)
                        <tr>
                            <td>
                                <p class="font-bold text-slate-900">{{ $ann->judul }}</p>
                                <p class="max-w-md truncate text-xs text-slate-500">{{ $ann->ringkasan }}</p>
                            </td>
                            <td><span class="badge bg-medical-100 text-medical-800">{{ $ann->kategori }}</span></td>
                            <td class="text-xs text-slate-600">{{ $ann->penulis }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.pengumuman.pin', $ann) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $ann->is_pinned ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $ann->is_pinned ? '📌 Disematkan' : 'Normal' }}
                                    </button>
                                </form>
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.pengumuman.edit', $ann) }}" class="btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $ann) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-slate-500">Belum ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($announcements->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $announcements->links() }}</div>
        @endif
    </div>
@endsection
