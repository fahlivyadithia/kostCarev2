<?php

use App\Http\Controllers\Admin\AssignmentController as AdminAssignmentController;
use App\Http\Controllers\Admin\CleanerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cleaner\JobController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Mahasiswa\AccountController as MahasiswaAccountController;
use App\Http\Controllers\Mahasiswa\OrderController as MahasiswaOrderController;
use App\Http\Controllers\Mahasiswa\ServiceController as MahasiswaServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('role:mahasiswa')->group(function () {
        Route::get('/services', [MahasiswaServiceController::class, 'index'])->name('services.index');
        Route::get('/services/{service}', [MahasiswaServiceController::class, 'show'])->name('services.show');
        Route::get('/favorites', [MahasiswaAccountController::class, 'favorites'])->name('favorites.index');
        Route::post('/favorites/{service}', [MahasiswaAccountController::class, 'storeFavorite'])->name('favorites.store');
        Route::delete('/favorites/{service}', [MahasiswaAccountController::class, 'destroyFavorite'])->name('favorites.destroy');
        Route::get('/addresses', [MahasiswaAccountController::class, 'addresses'])->name('addresses.index');
        Route::post('/addresses', [MahasiswaAccountController::class, 'storeAddress'])->name('addresses.store');
        Route::patch('/addresses/{address}', [MahasiswaAccountController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('/addresses/{address}', [MahasiswaAccountController::class, 'destroyAddress'])->name('addresses.destroy');
        Route::resource('orders', MahasiswaOrderController::class);
    });

    Route::prefix('cleaner')->name('cleaner.')->middleware('role:cleaner')->group(function () {
        Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/{assignment}', [JobController::class, 'show'])->name('jobs.show');
        Route::post('/jobs/{order}/accept', [JobController::class, 'accept'])
            ->middleware('throttle:10,1')
            ->name('jobs.accept');
        Route::patch('/jobs/{assignment}', [JobController::class, 'update'])->name('jobs.update');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::resource('services', ServiceController::class);
        Route::get('/cleaners/{cleaner}/completed-jobs', [CleanerController::class, 'completedJobs'])
            ->name('cleaners.completed-jobs');
        Route::resource('cleaners', CleanerController::class)->except('show');
        Route::resource('assignments', AdminAssignmentController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});
