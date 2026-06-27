<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard/{id}', [DashboardController::class, 'show']);
Route::post('/dashboard', [DashboardController::class, 'store']);
Route::patch('/dashboard/{id}', [DashboardController::class, 'update']);
Route::delete('/dashboard/{id}', [DashboardController::class, 'destroy']);
