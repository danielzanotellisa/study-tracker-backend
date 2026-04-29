<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GoalController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\StudySessionController;
use App\Http\Controllers\Api\SubjectController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:30,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('jwt');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('jwt');
});

Route::middleware('jwt')->group(function (): void {
    Route::apiResource('subjects', SubjectController::class);
    Route::apiResource('study-sessions', StudySessionController::class);
    Route::apiResource('goals', GoalController::class);

    Route::get('stats', [StatsController::class, 'index']);
    Route::get('stats/subject/{id}', [StatsController::class, 'subject']);
});
