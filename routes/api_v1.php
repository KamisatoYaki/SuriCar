<?php

use App\Http\Controllers\Api\V1\AnalysisController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserAnalysesController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    Route::apiResource('analyses', AnalysisController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::put('analyses/{analysis}', [AnalysisController::class, 'replace']);
    Route::patch('analyses/{analysis}', [AnalysisController::class, 'update']);
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
    Route::apiResource('users.analyses', UserAnalysesController::class)->only(['index'])->scoped();
});
