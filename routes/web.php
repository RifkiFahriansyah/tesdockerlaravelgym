<?php

use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
Route::get('/status-akun/{token}', [AuthController::class, 'showStatus'])->name('account.status');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/pembayaran/{payment}/bukti', [PaymentProofController::class, 'show'])
        ->name('payments.proof');
});

Route::middleware(['auth', 'role:member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {
        Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
        Route::post('/pengajuan', [MemberDashboardController::class, 'storeApplication'])->name('applications.store');
        Route::post('/pembayaran', [MemberDashboardController::class, 'storePayment'])->name('payments.store');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/akun/{user}', [AdminDashboardController::class, 'showAccount'])->name('accounts.show');
        Route::post('/akun/{user}/setujui', [AdminDashboardController::class, 'approveAccount'])->name('accounts.approve');
        Route::post('/akun/{user}/tolak', [AdminDashboardController::class, 'rejectAccount'])->name('accounts.reject');

        Route::get('/pengajuan/{application}', [AdminDashboardController::class, 'showApplication'])->name('applications.show');
        Route::post('/pengajuan/{application}/setujui', [AdminDashboardController::class, 'approveApplication'])->name('applications.approve');
        Route::post('/pengajuan/{application}/tolak', [AdminDashboardController::class, 'rejectApplication'])->name('applications.reject');

        Route::get('/pembayaran/{payment}', [AdminDashboardController::class, 'showPayment'])->name('payments.show');
        Route::post('/pembayaran/{payment}/setujui', [AdminDashboardController::class, 'approvePayment'])->name('payments.approve');
        Route::post('/pembayaran/{payment}/tolak', [AdminDashboardController::class, 'rejectPayment'])->name('payments.reject');

        Route::get('/pengumuman/buat', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/pengumuman/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });
