<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\OperationalSettingController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\QueueManagementController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Masyarakat & Pasien
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/jadwal', [PublicController::class, 'jadwal'])->name('jadwal');
Route::get('/alur-layanan', [PublicController::class, 'alurLayanan'])->name('alur-layanan');
Route::get('/antrean', [QueueController::class, 'index'])->name('antrean.index');
Route::post('/antrean', [QueueController::class, 'store'])->name('antrean.store');
Route::get('/antrean/{queueTicket}/tiket', [QueueController::class, 'tiket'])->name('antrean.tiket');
Route::get('/antrean/{queueTicket}/pdf', [QueueController::class, 'pdf'])->name('antrean.pdf');
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('pengumuman.index');
Route::get('/pengumuman/{announcement:slug}', [PublicController::class, 'pengumumanDetail'])->name('pengumuman.show');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');

// Autentikasi & Google OAuth
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// Gerbang Dashboard Pasien / Pengalihan ke Admin
Route::get('/dashboard', [DashboardController::class, 'entry'])
    ->middleware('auth')
    ->name('dashboard');

// Panel Pengelola (Admin & Staf Loket)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin|staff'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/antrean', [QueueManagementController::class, 'index'])->name('antrean.index');
    Route::get('/antrean/export-pdf', [QueueManagementController::class, 'exportPdf'])->name('antrean.export-pdf');
    Route::patch('/antrean/{queueTicket}/status', [QueueManagementController::class, 'updateStatus'])->name('antrean.status');
    Route::delete('/antrean/{queueTicket}', [QueueManagementController::class, 'destroy'])->name('antrean.destroy');

    Route::resource('dokter', DoctorController::class)->except(['show']);

    Route::patch('/jadwal/{jadwal}/status', [ScheduleController::class, 'updateStatus'])->name('jadwal.status');
    Route::resource('jadwal', ScheduleController::class)->except(['show']);

    Route::patch('/pengumuman/{pengumuman}/pin', [AnnouncementController::class, 'togglePin'])->name('pengumuman.pin');
    Route::resource('pengumuman', AnnouncementController::class)->except(['show']);

    // Hak Akses Khusus Administrator Puskesmas
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('poli', PoliController::class)->except(['show']);
        Route::get('/jam-layanan', [OperationalSettingController::class, 'hoursIndex'])->name('jam-layanan.index');
        Route::put('/jam-layanan/{operationalHour}', [OperationalSettingController::class, 'updateHour'])->name('jam-layanan.update');
        Route::get('/pengaturan', [OperationalSettingController::class, 'settingsEdit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [OperationalSettingController::class, 'settingsUpdate'])->name('pengaturan.update');
    });
});
