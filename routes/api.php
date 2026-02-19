<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes - LMS Adhivasindo
|--------------------------------------------------------------------------
*/

// Auth Routes (public)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected
    Route::middleware('auth:api')->group(function () {
        Route::post('logout',  [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me',       [AuthController::class, 'me']);
    });
});

// Protected Routes
Route::middleware('auth:api')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::apiResource('modules',  ModuleController::class);
    Route::apiResource('contents', ContentController::class);
    Route::get('schedules', [ScheduleController::class, 'index']);
    
    Route::get('users/pemateri-list', [UserController::class, 'pemateriList']);

    // Users
    Route::get('users',         [UserController::class, 'index']);
    Route::post('users',        [UserController::class, 'store']);
    Route::put('users/{id}',     [UserController::class, 'update']);
    Route::delete('users/{id}', [UserController::class, 'destroy']);
});
