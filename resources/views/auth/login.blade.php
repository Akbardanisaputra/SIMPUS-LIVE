<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIMPUS Puskesmas Cimanggung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 bg-medical-grid flex min-h-screen items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md space-y-5">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-medical-500 to-medical-700 text-2xl font-black text-white shadow-sm">+</span>
                <span class="font-display text-2xl font-extrabold text-slate-900">SIMPUS Cimanggung</span>
            </a>
            <p class="mt-1.5 text-xs font-semibold text-slate-500">Portal Layanan &amp; Administrasi Puskesmas Cimanggung</p>
        </div>

        <div class="card p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke Sistem</h1>
            <p class="mt-1 text-sm text-slate-500">Untuk Administrator, Staf Loket, maupun Pasien.</p>

            @if (session('warning'))
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs font-semibold text-amber-800">⚠️ {{ session('warning') }}</div>
            @endif

            @if (session('error'))
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700">⛔ {{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input" placeholder="admin@pkmcimanggung.go.id">
                </div>

                <div>
                    <label for="password" class="label">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="input" placeholder="••••••••">
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-medical-600 focus:ring-medical-600">
                    Ingat sesi saya
                </label>

                <button type="submit" class="btn-primary w-full">Masuk Sekarang</button>
            </form>

            <div class="my-5 flex items-center gap-3 text-xs text-slate-400">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span>atau</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <a href="{{ route('google.redirect') }}" class="btn-outline w-full">
                <span>🔐</span>
                <span>Masuk dengan Google (OAuth)</span>
            </a>

            <p class="mt-5 text-center text-xs text-slate-600">
                Pasien baru? <a href="{{ route('register') }}" class="font-bold text-medical-700 hover:underline">Daftar akun di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
