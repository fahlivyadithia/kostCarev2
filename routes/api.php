<?php

<<<<<<< HEAD
<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CleanerJobController;

/*
|--------------------------------------------------------------------------
| API Routes - Cleaner Module Only
|--------------------------------------------------------------------------
|
| REST API endpoints untuk modul Cleaner dengan Sanctum authentication.
| Assessment 3 PABW - minimum 3 endpoint REST API lengkap.
|
*/

// Public routes - Authentication
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes - Cleaner only (requires Sanctum authentication)
Route::middleware(['auth:sanctum'])->prefix('cleaner')->group(function () {
    // 1. GET /api/cleaner/jobs - Get available jobs and my assignments
    Route::get('/jobs', [CleanerJobController::class, 'index']);
    
    // 2. POST /api/cleaner/jobs/{order}/accept - Accept a job
    Route::post('/jobs/{order}/accept', [CleanerJobController::class, 'accept']);
    
    // 3. PATCH /api/cleaner/jobs/{assignment}/status - Update job status
    Route::patch('/jobs/{assignment}/status', [CleanerJobController::class, 'updateStatus']);
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
=======
=======
use App\Http\Controllers\Api\Admin\AssignmentController as AdminAssignmentController;
use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\Admin\CleanerController as AdminCleanerController;
use App\Http\Controllers\Api\Admin\ServiceController as AdminServiceController;
>>>>>>> upstream/main
use App\Http\Controllers\Api\Mahasiswa\AddressController;
use App\Http\Controllers\Api\Mahasiswa\FavoriteController;
use App\Http\Controllers\Api\Mahasiswa\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('api.admin.login');

Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->name('api.admin.')
    ->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::apiResource('services', AdminServiceController::class);
        Route::apiResource('cleaners', AdminCleanerController::class);
        Route::apiResource('assignments', AdminAssignmentController::class);
    });

Route::middleware(['web', 'auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('api.mahasiswa.')
    ->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::patch('/orders/{order}', [OrderController::class, 'update']);
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
        Route::delete('/favorites/{service}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

        Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
        Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
        Route::get('/addresses/{address}', [AddressController::class, 'show'])->name('addresses.show');
        Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::patch('/addresses/{address}', [AddressController::class, 'update']);
        Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    });
>>>>>>> upstream/main
