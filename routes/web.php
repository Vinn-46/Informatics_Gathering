<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Panitia;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Peserta;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// ---- Publik ---------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/faq', 'faq')->name('faq');
Route::view('/kontak', 'contact')->name('contact');

// Ganti bahasa dari panel Pengaturan, lalu kembali ke halaman semula
Route::get('/bahasa/{locale}', fn (string $locale) => back()->withCookie(cookie()->forever('locale', $locale)))
    ->whereIn('locale', ['id', 'en'])
    ->name('locale');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

Route::get('/daftar', [RegistrationController::class, 'create'])->name('registration');
Route::post('/daftar', [RegistrationController::class, 'store'])->middleware('throttle:10,1')->name('registration.store');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Akun (peserta dan panitia) -------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/akun/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/akun/password', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

// ---- Peserta ----------------------------------------------------------------
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/pembayaran', [Peserta\PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran', [Peserta\PaymentController::class, 'store'])->name('payment.store');

    Route::get('/dashboard', [Peserta\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [Peserta\DashboardController::class, 'editData'])->name('peserta.data.edit');
    Route::put('/dashboard/data', [Peserta\DashboardController::class, 'updateData'])->name('peserta.data.update');
    Route::get('/dashboard/guide-book', [Peserta\DashboardController::class, 'guidebook'])->name('guidebook.download');
});

// Bukti pembayaran: pemilik dan panitia (dicek di dalam controller)
Route::get('/bukti-pembayaran/{peserta}', PaymentProofController::class)
    ->middleware('auth')
    ->name('payment.proof');

// ---- Panitia ----------------------------------------------------------------
Route::middleware(['auth', 'role:panitia'])
    ->prefix('panitia')
    ->name('panitia.')
    ->group(function () {
        Route::get('/', [Panitia\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/rekap/unduh', [Panitia\DashboardController::class, 'export'])->name('export');

        Route::get('/peserta', [Panitia\PesertaController::class, 'index'])->name('peserta.index');
        Route::get('/peserta/{peserta}', [Panitia\PesertaController::class, 'show'])->name('peserta.show');
        Route::patch('/peserta/{peserta}/data', [Panitia\PesertaController::class, 'verifyData'])->name('peserta.verify-data');
        Route::patch('/peserta/{peserta}/pembayaran', [Panitia\PesertaController::class, 'verifyPayment'])->name('peserta.verify-payment');
        Route::patch('/peserta/{peserta}/password', [Panitia\PesertaController::class, 'resetPassword'])->name('peserta.reset-password');
        Route::delete('/peserta/{peserta}', [Panitia\PesertaController::class, 'destroy'])->name('peserta.destroy');

        // Satu halaman untuk timeline dan guide book
        Route::get('/pengaturan-acara', [Panitia\EventSettingsController::class, 'index'])->name('event-settings');

        Route::resource('timeline', Panitia\TimelineController::class)->only(['store', 'edit', 'update', 'destroy']);

        Route::post('/guide-book', [Panitia\GuidebookController::class, 'update'])->name('guidebook.update');
        Route::get('/guide-book/unduh', [Panitia\GuidebookController::class, 'download'])->name('guidebook.download');
        Route::get('/guide-book/pratinjau', [Panitia\GuidebookController::class, 'preview'])->name('guidebook.preview');
        Route::delete('/guide-book', [Panitia\GuidebookController::class, 'destroy'])->name('guidebook.destroy');
    });