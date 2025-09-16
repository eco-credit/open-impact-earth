<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OutputController;
use App\Http\Controllers\Api\LandAreaController;
use App\Http\Controllers\Api\GeoreferenceController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\GdprController;
use App\Http\Controllers\Api\MilestoneFilesController;
use App\Http\Controllers\Api\MilestonesController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('outputs', OutputController::class)->only(['index', 'show']);
    Route::apiResource('land-areas', LandAreaController::class)->only(['store', 'show', 'destroy']);
    Route::apiResource('georeferences', GeoreferenceController::class)->only(['store', 'show', 'update', 'destroy']);

    Route::get('user', [UsersController::class, 'showAuthenticated']);
    Route::put('user', [UsersController::class, 'updateAuthenticated']);
    Route::delete('user', [UsersController::class, 'deleteAuthenticated']);

    Route::post('gdpr', [GdprController::class, 'store']);

    Route::apiResource('milestone-files', MilestoneFilesController::class)->only(['store', 'index']);

    Route::apiResource('milestones', MilestonesController::class)->only(['index', 'show']);
}); 