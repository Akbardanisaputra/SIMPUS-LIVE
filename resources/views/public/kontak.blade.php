@extends('layouts.public')

@section('title', 'Kontak & Lokasi — ' . $setting->nama)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="mb-6">
            <span class="badge bg-red-100 text-red-700">Siaga UGD & Ambulans 24 Jam</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Kontak Darurat & Lokasi Puskesmas</h1>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="card space-y-4 p-6 lg:col-span-5">
                <h2 class="text-xl font-bold text-slate-900">{{ $setting->nama }}</h2>
                <p class="text-xs text-slate-600">{{ $setting->alamat }}</p>

                <div class="space-y-3 border-t border-slate-100 pt-4 text-sm">
                    <div class="rounded-xl bg-red-50 p-3.5">
                        <p class="text-xs font-bold uppercase text-red-700">🚑 Hotline UGD & Ambulans 24 Jam</p>
                        <p class="mt-1 font-display text-xl font-extrabold text-red-700">{{ $setting->telepon_darurat }}</p>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Telepon Kantor</span>
                        <span class="font-bold">{{ $setting->telepon }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Email Resmi</span>
                        <span class="font-semibold">{{ $setting->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Kepala Puskesmas</span>
                        <span class="font-semibold">{{ $setting->kepala_puskesmas }}</span>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="https://wa.me/{{ $setting->whatsapp }}" target="_blank" class="btn-primary w-full">💬 Hubungi WhatsApp Informasi</a>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Wilayah Binaan (12 Desa)</p>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($desaBinaan as $desa)
                            <span class="badge bg-medical-50 text-medical-800">{{ $desa }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden lg:col-span-7">
                <iframe
                    src="{{ $mapsEmbed }}"
                    class="h-96 w-full border-0 lg:h-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Lokasi Puskesmas Cimanggung"
                ></iframe>
            </div>
        </div>
    </div>
@endsection
