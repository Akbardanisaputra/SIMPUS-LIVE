<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — SIMPUS Puskesmas Cimanggung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0"
        >
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-medical-500 to-medical-700 text-lg font-black text-white">
                        +
                    </span>
                    <div>
                        <p class="font-display text-sm font-extrabold leading-tight text-slate-900">SIMPUS Cimanggung</p>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-medical-600">Panel Pengelola</p>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Tutup">✕</button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Ringkasan</p>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold text-slate-700 transition hover:bg-medical-50">
                    <span>🏥</span>
                    <span>Portal Publik Warga</span>
                </a>

                <p class="px-3 pb-1 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Pelayanan &amp; Medis</p>

                <a href="{{ route('admin.antrean.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.antrean.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                    <span>🎫</span>
                    <span>Antrean Pasien Live</span>
                </a>

                <a href="{{ route('admin.jadwal.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.jadwal.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                    <span>🗓️</span>
                    <span>Jadwal Dokter</span>
                </a>

                <a href="{{ route('admin.dokter.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.dokter.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                    <span>👨‍⚕️</span>
                    <span>Tenaga Medis</span>
                </a>

                <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.pengumuman.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                    <span>📢</span>
                    <span>Pengumuman Warga</span>
                </a>

                @role('admin')
                    <p class="px-3 pb-1 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Administrasi Utama</p>

                    <a href="{{ route('admin.poli.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.poli.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                        <span>🩺</span>
                        <span>Unit Poli &amp; Kuota</span>
                    </a>

                    <a href="{{ route('admin.jam-layanan.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.jam-layanan.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                        <span>⏰</span>
                        <span>Jam Operasional</span>
                    </a>

                    <a href="{{ route('admin.pengaturan.edit') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-semibold transition {{ request()->routeIs('admin.pengaturan.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-slate-700 hover:bg-medical-50' }}">
                        <span>⚙️</span>
                        <span>Profil Puskesmas</span>
                    </a>
                @endrole
            </nav>

            <div class="border-t border-slate-200 p-4">
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="truncate text-xs font-bold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                    <span class="badge mt-2 bg-medical-100 uppercase text-medical-800">
                        {{ auth()->user()->getRoleNames()->first() ?? 'staff' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn-outline btn-sm w-full">Keluar Sistem</button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/95 px-4 py-3.5 backdrop-blur sm:px-6">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="rounded-xl border border-slate-200 bg-slate-50 p-2 lg:hidden" aria-label="Menu">☰</button>
                    <div>
                        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">@yield('title', 'Dashboard')</h1>
                        @hasSection('subtitle')
                            <p class="text-xs text-slate-500">@yield('subtitle')</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @yield('actions')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-medical-200 bg-medical-50 px-4 py-3 text-sm font-semibold text-medical-800">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">
                        ⚠️ {{ session('warning') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        ⛔ {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-bold">Periksa kembali data yang diinput:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
