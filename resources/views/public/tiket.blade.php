@extends('layouts.public')

@section('title', 'Tiket Antrean ' . $queueTicket->nomor_antrean)

@section('content')
    <div class="mx-auto max-w-xl px-4 py-10 sm:px-6">
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-r from-medical-600 to-medical-800 px-6 py-6 text-center text-white">
                <p class="text-xs font-bold uppercase tracking-widest text-medical-100">{{ $status['setting']->nama }}</p>
                <p class="mt-2 font-display text-5xl font-black tracking-tight">{{ $queueTicket->nomor_antrean }}</p>
                <span class="badge mt-3 bg-white/20 text-white">Status: {{ $queueTicket->status }}</span>
            </div>

            <div class="space-y-3 p-6 text-sm">
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Nama Pasien</span>
                    <span class="font-bold text-slate-900">{{ $queueTicket->nama_pasien }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">NIK</span>
                    <span class="font-mono font-semibold text-slate-800">{{ $queueTicket->nik }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Unit Poli Tujuan</span>
                    <span class="font-bold text-medical-700">{{ $queueTicket->poli->nama }} ({{ $queueTicket->poli->ruangan }})</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Tanggal Kunjungan</span>
                    <span class="font-semibold">{{ $queueTicket->tanggal_kunjungan->format('d F Y') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Pembiayaan</span>
                    <span class="badge bg-slate-100 text-slate-800">{{ $queueTicket->jenis_pasien }} {{ $queueTicket->no_bpjs ? '• '.$queueTicket->no_bpjs : '' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Antrean di Depan Anda</span>
                    <span class="font-bold text-amber-600">{{ $aheadCount }} pasien</span>
                </div>

                @if ($queueTicket->keluhan)
                    <div class="rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
                        <strong>Keluhan:</strong> {{ $queueTicket->keluhan }}
                    </div>
                @endif

                <div class="grid gap-3 pt-4 sm:grid-cols-2">
                    <a href="{{ route('antrean.pdf', $queueTicket) }}" class="btn-primary">
                        📄 Download Tiket PDF
                    </a>
                    <a
                        href="https://wa.me/{{ $status['setting']->whatsapp }}?text={{ urlencode('Halo Puskesmas Cimanggung, saya telah mendaftar antrean online dengan nomor ' . $queueTicket->nomor_antrean . ' atas nama ' . $queueTicket->nama_pasien . ' (' . $queueTicket->poli->nama . ').') }}"
                        target="_blank"
                        class="btn-outline"
                    >
                        💬 Kirim ke WhatsApp
                    </a>
                </div>

                <div class="pt-2 text-center">
                    <a href="{{ route('antrean.index') }}" class="text-xs font-bold text-medical-700 hover:underline">← Kembali ke Halaman Antrean</a>
                </div>
            </div>
        </div>
    </div>
@endsection
