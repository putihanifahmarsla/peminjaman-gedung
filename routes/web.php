<?php

use App\Http\Controllers\Admin\BlockedEmailController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\BorrowingController as UserBorrowingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/informasi-gedung', [HomeController::class, 'buildings'])->name('buildings.index');

// User Routes
Route::prefix('user')->name('user.')->group(function () {
    // Informasi Gedung

    // Peminjaman
    Route::get('/borrow', [UserBorrowingController::class, 'create'])->name('borrow.create');
    Route::post('/borrow/recommendation', [UserBorrowingController::class, 'getRecommendation'])->name('borrow.recommendation');
    Route::post('/borrow/store', [UserBorrowingController::class, 'store'])->name('borrow.store');

    // Cek Status
    Route::get('/cek-status', [UserBorrowingController::class, 'statusPage'])->name('borrow.status');
    Route::post('/cek-status/search', [UserBorrowingController::class, 'checkStatus'])->name('borrow.status.search');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Routes
Route::prefix('admin')
    ->middleware('auth')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Facilities CRUD
        Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        // Buildings CRUD
        Route::get('/buildings', [BuildingController::class, 'index'])->name('buildings.index');
        Route::get('/buildings/{building}', [BuildingController::class, 'show'])->name('buildings.show');
        Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');
        Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('buildings.update');
        Route::delete('/buildings/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');

        // Borrowings
        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
        Route::get('/borrowings/print', [BorrowingController::class, 'print'])->name('borrowings.print');
        Route::get('/borrowings/{id}', [BorrowingController::class, 'show'])->name('borrowings.show');
        Route::get('/borrowings-events', [BorrowingController::class, 'calendarEvents'])->name('borrowings.calendarEvents');
        Route::put('/borrowings/{id}/status', [BorrowingController::class, 'updateStatus'])->name('borrowings.updateStatus');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

        // Blocked Emails
        Route::get('/blocked-emails', [BlockedEmailController::class, 'index'])->name('blocked-emails.index');
        Route::post('/blocked-emails', [BlockedEmailController::class, 'store'])->name('blocked-emails.store');
        Route::delete('/blocked-emails/{blockedEmail}', [BlockedEmailController::class, 'destroy'])->name('blocked-emails.destroy');
    });

