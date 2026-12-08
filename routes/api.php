<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PaperController;
use App\Http\Controllers\Api\ProgressLogController;
use App\Http\Controllers\Api\ReadingListController;
use App\Http\Controllers\Api\ResearchItemController;
use Illuminate\Support\Facades\Route;

Route::get('/health-check', fn () => response()->json([
    'success' => true, 'message' => 'API is healthy', 'data' => null,
]));

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/otp-request', [AuthController::class, 'requestLoginOtp']);
    Route::post('/otp-verify', [AuthController::class, 'verifyLoginOtp']);
    Route::post('/password/otp-request', [AuthController::class, 'requestPasswordOtp']);
    Route::post('/password/otp-verify', [AuthController::class, 'verifyPasswordOtp']);
    Route::post('/password/reset', [AuthController::class, 'resetPassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('research-items', ResearchItemController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::post('/research-items/{item}/logs', [ProgressLogController::class, 'store']);
    Route::post('/research-items/{item}/papers', [ResearchItemController::class, 'syncPapers']);

    Route::get('/papers', [PaperController::class, 'index']);
    Route::post('/papers', [PaperController::class, 'store']);
    Route::put('/papers/{paper}', [PaperController::class, 'update']);
    Route::get('/reading-list', ReadingListController::class);
});
