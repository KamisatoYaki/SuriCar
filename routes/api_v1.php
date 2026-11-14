<?php

use App\Http\Controllers\Api\V1\AnalysisController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserAnalysesController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: the auth:api middleware rejects requests without a valid token (401)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Analyses: list, create, show, delete
    Route::apiResource('analyses', AnalysisController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::put('analyses/{analysis}', [AnalysisController::class, 'replace']);
    Route::patch('analyses/{analysis}', [AnalysisController::class, 'update']);

    // Authors are read only: users who own analyses
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

    // Users (management)
    Route::apiResource('users', UserController::class)->except(['update']);
    Route::put('users/{user}', [UserController::class, 'replace']);
    Route::patch('users/{user}', [UserController::class, 'update']);

    // Analyses of one user: GET /users/{user}/analyses
    Route::apiResource('users.analyses', UserAnalysesController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    Route::put('users/{user}/analyses/{analysis}', [UserAnalysesController::class, 'replace'])
        ->scopeBindings();
    Route::patch('users/{user}/analyses/{analysis}', [UserAnalysesController::class, 'update'])
        ->scopeBindings();
});
