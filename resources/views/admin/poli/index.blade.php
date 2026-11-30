@extends('layouts.admin')

@section('title', 'Unit Poli & Kuota Harian')
@section('subtitle', 'Pengaturan poli pelayanan dan batas kuota antrean online per hari')

@section('actions')
    <a href="{{ route('admin.poli.create') }}" class="btn-primary btn-sm sm:btn">➕ Tambah Poli</a>
@endsection

@section('content')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Unit Poli</th>
                        <th>Ruangan</th>
                        <th>Kuota/Hari</th>
                        <th>Nakes</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($polis as $poli)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold">{{ $poli->kode }}</code></td>
                            <td>
                                <p class="font-bold text-slate-900">{{ $poli->ikon }} {{ $poli->nama }}</p>
                                <p class="max-w-md truncate text-xs text-slate-500">{{ $poli->deskripsi }}</p>
                            </td>
                            <td class="text-xs">{{ $poli->ruangan }}</td>
                            <td><span class="badge bg-medical-50 text-medical-800">{{ $poli->kuota_per_hari }} pasien</span></td>
                            <td class="text-xs">{{ $poli->doctors_count }} nakes</td>
                            <td>
                                @if ($poli->is_active)
                                    <span class="badge bg-medical-100 text-medical-800">Aktif</span>
                                @else
                                    <span class="badge bg-slate-200 text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.poli.edit', $poli) }}" class="btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.poli.destroy', $poli) }}" class="inline" onsubmit="return confirm('Hapus unit {{ $poli->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
