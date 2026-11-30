<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien — SIMPUS Puskesmas Cimanggung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 bg-medical-grid flex min-h-screen items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md space-y-5">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-medical-500 to-medical-700 text-2xl font-black text-white shadow-sm">+</span>
                <span class="font-display text-2xl font-extrabold text-slate-900">SIMPUS Cimanggung</span>
            </a>
        </div>

        <div class="card p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Akun Pasien</h1>
            <p class="mt-1 text-sm text-slate-500">Simpan riwayat pendaftaran antrean online Anda dengan mudah.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="label">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="input">
                </div>
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input">
                </div>
                <div>
                    <label for="no_hp" class="label">No. WhatsApp</label>
                    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" class="input">
                </div>
                <div>
                    <label for="alamat" class="label">Alamat Desa / Kecamatan</label>
                    <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" class="input">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Kata Sandi</label>
                        <input id="password" type="password" name="password" required class="input">
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="input">
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
            </form>

            <p class="mt-5 text-center text-xs text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-medical-700 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
