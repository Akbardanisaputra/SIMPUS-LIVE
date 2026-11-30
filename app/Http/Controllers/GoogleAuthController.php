<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()
                ->route('login')
                ->with('warning', 'Kredensial Google OAuth belum diatur di file .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()
                ->route('login')
                ->with('error', 'Autentikasi Google dibatalkan atau gagal diproses.');
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Pasien Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(24)),
            ]);
            $user->assignRole('pasien');
        }

        if (! $user->is_active) {
            return redirect()
                ->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Berhasil masuk dengan akun Google: '.$user->name);
    }
}
