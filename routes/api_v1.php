<?php

use App\Http\Controllers\Api\V1\AnalysisController;
use Illuminate\Support\Facades\Route;

Route::apiResource('analyses', AnalysisController::class)->only(['index']);
