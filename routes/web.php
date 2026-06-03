<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\BorrowingController as UserBorrowingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/informasi-gedung', [HomeController::class, 'buildings'])->name('buildings.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/borrow', [UserBorrowingController::class, 'create'])->name('borrow.create');
    Route::post('/borrow/recommendation', [UserBorrowingController::class, 'getRecommendation'])->name('borrow.recommendation');
    Route::post('/borrow/store', [UserBorrowingController::class, 'store'])->name('borrow.store');

    // Cek Status Routes
    Route::get('/cek-status', [UserBorrowingController::class, 'statusPage'])->name('borrow.status');
    Route::post('/cek-status/search', [UserBorrowingController::class, 'checkStatus'])->name('borrow.status.search');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Facilities CRUD
    Route::get('/facilities', [\App\Http\Controllers\Admin\FacilityController::class, 'index'])->name('facilities.index');
    Route::post('/facilities', [\App\Http\Controllers\Admin\FacilityController::class, 'store'])->name('facilities.store');
    Route::put('/facilities/{facility}', [\App\Http\Controllers\Admin\FacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/facilities/{facility}', [\App\Http\Controllers\Admin\FacilityController::class, 'destroy'])->name('facilities.destroy');

    // Buildings CRUD
    Route::get('/buildings', [\App\Http\Controllers\Admin\BuildingController::class, 'index'])->name('buildings.index');
    Route::get('/buildings/{building}', [\App\Http\Controllers\Admin\BuildingController::class, 'show'])->name('buildings.show');
    Route::post('/buildings', [\App\Http\Controllers\Admin\BuildingController::class, 'store'])->name('buildings.store');
    Route::put('/buildings/{building}', [\App\Http\Controllers\Admin\BuildingController::class, 'update'])->name('buildings.update');
    Route::delete('/buildings/{building}', [\App\Http\Controllers\Admin\BuildingController::class, 'destroy'])->name('buildings.destroy');

    // Borrowings
    Route::get('/borrowings', [\App\Http\Controllers\Admin\BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/print', [\App\Http\Controllers\Admin\BorrowingController::class, 'print'])->name('borrowings.print');
    Route::get('/borrowings/{id}', [\App\Http\Controllers\Admin\BorrowingController::class, 'show'])->name('borrowings.show');
    Route::get('/borrowings-events', [\App\Http\Controllers\Admin\BorrowingController::class, 'calendarEvents'])->name('borrowings.calendarEvents');
    Route::put('/borrowings/{id}/status', [\App\Http\Controllers\Admin\BorrowingController::class, 'updateStatus'])->name('borrowings.updateStatus');
});
