<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $status['setting']->nama ?? 'UPTD Puskesmas Cimanggung')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 bg-medical-grid flex min-h-screen flex-col text-slate-800 antialiased" x-data="{ mobileOpen: false }">
    @php
        $setting = $status['setting'];
    @endphp

    <!-- Top Emergency Strip -->
    <div class="bg-medical-900 px-4 py-2 text-xs text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-semibold">{{ $setting->dinas }}</span>
                <span class="hidden text-medical-300 sm:inline">•</span>
                <span class="hidden text-medical-100 sm:inline">{{ $setting->alamat }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-600/90 px-2.5 py-0.5 font-bold">
                    🚑 UGD 24 Jam: {{ $setting->telepon_darurat }}
                </span>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-medical-500 to-medical-700 text-xl font-black text-white shadow-sm">
                    +
                </span>
                <div>
                    <p class="font-display text-base font-extrabold leading-tight text-slate-900 sm:text-lg">{{ $setting->nama }}</p>
                    <div class="mt-0.5 flex items-center gap-2">
                        @if ($status['is_open'])
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-medical-700">
                                <span class="h-2 w-2 rounded-full bg-medical-500"></span>
                                {{ $status['label'] }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-600">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                {{ $status['label'] }}
                            </span>
                        @endif
                    </div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden items-center gap-1 text-sm font-semibold lg:flex">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('home') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Beranda</a>
                <a href="{{ route('jadwal') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('jadwal') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Jadwal Dokter</a>
                <a href="{{ route('alur-layanan') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('alur-layanan') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Alur &amp; Jam Layanan</a>
                <a href="{{ route('antrean.index') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('antrean.*') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Antrean Online</a>
                <a href="{{ route('pengumuman.index') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('pengumuman.*') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Pengumuman</a>
                <a href="{{ route('kontak') }}" class="rounded-lg px-3 py-2 transition {{ request()->routeIs('kontak') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100' }}">Kontak</a>
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('antrean.index') }}" class="btn-primary btn-sm">Daftar Antrean</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-outline btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline btn-sm">Portal Staf / Masuk</a>
                @endauth
            </div>

            <button @click="mobileOpen = !mobileOpen" class="rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden" aria-label="Menu">
                ☰
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-cloak x-show="mobileOpen" class="border-t border-slate-200 bg-white px-4 py-3 lg:hidden">
            <nav class="space-y-1 text-sm font-semibold">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Beranda</a>
                <a href="{{ route('jadwal') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Jadwal Dokter</a>
                <a href="{{ route('alur-layanan') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Alur &amp; Jam Layanan</a>
                <a href="{{ route('antrean.index') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Antrean Online</a>
                <a href="{{ route('pengumuman.index') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Pengumuman</a>
                <a href="{{ route('kontak') }}" class="block rounded-lg px-3 py-2 hover:bg-medical-50">Kontak &amp; Lokasi</a>
                <div class="pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary w-full">Dashboard Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline w-full">Masuk / Portal Staf</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
                <div class="rounded-xl border border-medical-200 bg-medical-50 px-4 py-3 text-sm font-semibold text-medical-800">
                    ✅ {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-medical-950 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="font-display text-lg font-extrabold text-white">{{ $setting->nama }}</p>
                <p class="mt-1 text-xs font-semibold text-medical-300">{{ $setting->dinas }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $setting->tagline }}</p>
                <p class="mt-4 text-xs text-slate-400">
                    📍 {{ $setting->alamat }}<br>
                    📞 Telp: {{ $setting->telepon }} • 🚑 UGD: {{ $setting->telepon_darurat }}<br>
                    ✉️ {{ $setting->email }}
                </p>
            </div>

            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-wider text-medical-300">Navigasi Cepat</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('jadwal') }}" class="hover:text-white">Jadwal Dokter &amp; Poli</a></li>
                    <li><a href="{{ route('alur-layanan') }}" class="hover:text-white">Jam Kerja &amp; Alur Berobat</a></li>
                    <li><a href="{{ route('antrean.index') }}" class="hover:text-white">Pendaftaran Antrean Online</a></li>
                    <li><a href="{{ route('pengumuman.index') }}" class="hover:text-white">Pengumuman Kesehatan</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Login Admin &amp; Petugas</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <p class="text-xs font-bold uppercase tracking-wider text-medical-300">Wilayah Kerja (12 Desa Binaan)</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (config('puskesmas.desa_binaan', []) as $desa)
                        <span class="rounded-lg bg-medical-900/90 px-2.5 py-1 text-xs text-medical-100">{{ $desa }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="border-t border-medical-900 py-4 text-center text-xs text-slate-400">
            SIMPUS {{ $setting->nama }} — Dibangun dengan Laravel &amp; MySQL
        </div>
    </footer>
</body>
</html>
