<?php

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
