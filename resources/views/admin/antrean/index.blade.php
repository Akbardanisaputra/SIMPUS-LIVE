@extends('layouts.admin')

@section('title', 'Manajemen Antrean Pasien Live')
@section('subtitle', 'Panggil pasien dengan audio suara, tandai selesai, dan cetak rekap harian PDF')

@section('actions')
    <a href="{{ route('admin.antrean.export-pdf', ['tanggal' => $tanggal]) }}" class="btn-outline btn-sm sm:btn">📄 Export Rekap PDF</a>
@endsection

@section('content')
    <div class="card overflow-hidden" x-data="{
        panggilSuara(nomor, poli) {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                const pesan = new SpeechSynthesisUtterance('Nomor antrean ' + nomor.split('').join(' ') + ', silakan menuju ' + poli);
                pesan.lang = 'id-ID';
                pesan.rate = 0.92;
                window.speechSynthesis.speak(pesan);
            }
        }
    }">
        <form method="GET" action="{{ route('admin.antrean.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-wrap gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="input sm:w-44">
                <select name="poli_id" class="input sm:w-48">
                    <option value="">Semua Poli</option>
                    @foreach ($polis as $p)
                        <option value="{{ $p->id }}" @selected((string) $poliId === (string) $p->id)>{{ $p->nama }}</option>
                    @endforeach
                </select>
                <select name="status" class="input sm:w-40">
                    <option value="">Semua Status</option>
                    <option value="MENUNGGU" @selected($statusFilter === 'MENUNGGU')>Menunggu</option>
                    <option value="DIPANGGIL" @selected($statusFilter === 'DIPANGGIL')>Dipanggil</option>
                    <option value="SELESAI" @selected($statusFilter === 'SELESAI')>Selesai</option>
                    <option value="BATAL" @selected($statusFilter === 'BATAL')>Batal</option>
                </select>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / nama / NIK..." class="input sm:w-52">
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.antrean.index') }}" class="btn-outline btn-sm">Hari Ini</a>
            </div>
            <p class="text-xs font-semibold text-slate-500">Total: {{ $queues->total() }} antrean</p>
        </form>

        <div class="overflow-x-auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Pasien & NIK</th>
                        <th>Poli</th>
                        <th>Pembiayaan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($queues as $q)
                        <tr>
                            <td>
                                <span class="font-display text-base font-extrabold text-medical-700">{{ $q->nomor_antrean }}</span>
                                <p class="text-[11px] text-slate-400">{{ $q->tanggal_kunjungan->format('d/m/Y') }}</p>
                            </td>
                            <td>
                                <p class="font-bold text-slate-900">{{ $q->nama_pasien }}</p>
                                <p class="font-mono text-[11px] text-slate-500">NIK: {{ $q->nik }} • HP: {{ $q->no_hp }}</p>
                                @if ($q->keluhan)
                                    <p class="text-[11px] text-slate-500">Keluhan: {{ $q->keluhan }}</p>
                                @endif
                            </td>
                            <td><span class="badge bg-slate-100 text-slate-700">{{ $q->poli->nama }}</span></td>
                            <td>
                                <span class="badge bg-medical-50 text-medical-800">{{ $q->jenis_pasien }}</span>
                            </td>
                            <td>
                                @if ($q->status === 'MENUNGGU')
                                    <span class="badge bg-amber-100 text-amber-800">MENUNGGU</span>
                                @elseif ($q->status === 'DIPANGGIL')
                                    <span class="badge bg-sky-100 text-sky-800">DIPANGGIL</span>
                                @elseif ($q->status === 'SELESAI')
                                    <span class="badge bg-medical-100 text-medical-800">SELESAI</span>
                                @else
                                    <span class="badge bg-red-100 text-red-700">BATAL</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-right space-x-1">
                                <button
                                    type="button"
                                    @click="panggilSuara('{{ $q->nomor_antrean }}', '{{ $q->poli->nama }}')"
                                    class="btn-outline btn-sm"
                                    title="Panggil suara speaker"
                                >
                                    🔊
                                </button>

                                @if ($q->status !== 'DIPANGGIL' && $q->status !== 'SELESAI')
                                    <form method="POST" action="{{ route('admin.antrean.status', $q) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="DIPANGGIL">
                                        <button type="submit" class="btn-amber btn-sm">Panggil</button>
                                    </form>
                                @endif

                                @if ($q->status !== 'SELESAI')
                                    <form method="POST" action="{{ route('admin.antrean.status', $q) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="SELESAI">
                                        <button type="submit" class="btn-primary btn-sm">Selesai</button>
                                    </form>
                                @endif

                                @if ($q->status !== 'BATAL' && $q->status !== 'SELESAI')
                                    <form method="POST" action="{{ route('admin.antrean.status', $q) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="BATAL">
                                        <button type="submit" class="btn-danger btn-sm">Batal</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-slate-500">Tidak ada data antrean pada filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($queues->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $queues->links() }}</div>
        @endif
    </div>
@endsection
