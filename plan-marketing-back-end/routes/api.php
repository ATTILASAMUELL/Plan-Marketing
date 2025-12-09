<?php

use App\Infrastructure\Http\Controllers\Api\HealthController;
use App\Infrastructure\Http\Controllers\Api\ProjectController;
use App\Infrastructure\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'check']);

// Projects routes
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::patch('/projects/{id}', [ProjectController::class, 'update']);
Route::put('/projects/{id}', [ProjectController::class, 'update']);

// Tasks routes
Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/{id}/toggle', [TaskController::class, 'toggle']);
Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

