<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PermitLetterController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

// Verifikasi QR Surat Izin Publik (dapat diakses petugas keamanan tanpa login)
Route::get('/verifikasi-surat/{token}', [PermitLetterController::class, 'verify'])
    ->name('permits.verify');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Admin (CRUD Penuh Gedung, Fasilitas, Organisasi)
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('buildings', BuildingController::class)->except(['index', 'show']);
        Route::resource('facilities', FacilityController::class)->except(['index', 'show']);
        Route::resource('organizations', OrganizationController::class)->except(['index', 'show']);

        Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
        Route::post('/borrowings/{borrowing}/complete', [BorrowingController::class, 'complete'])->name('borrowings.complete');
        Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
    });

    // Akses Bersama (Admin & User Organisasi)
    Route::resource('buildings', BuildingController::class)->only(['index', 'show']);
    Route::resource('facilities', FacilityController::class)->only(['index', 'show']);
    Route::resource('organizations', OrganizationController::class)->only(['index', 'show']);

    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::post('/borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])->name('borrowings.cancel');

    Route::get('/permits', [PermitLetterController::class, 'index'])->name('permits.index');
    Route::get('/permits/{permitLetter}', [PermitLetterController::class, 'show'])->name('permits.show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
});
