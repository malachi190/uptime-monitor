<?php

use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Auth
Route::post('/add-user', [UserController::class, 'createUser']);
Route::post('/authenticate', [UserController::class, 'authenticateUser']);

// Monitor
Route::post('/monitors', [MonitorController::class, 'addUrl'])->middleware('auth:sanctum');
Route::get('/monitors', [MonitorController::class, 'fetchMonitors'])->middleware('auth:sanctum');
Route::get('/monitors/{id}/history', [HistoryController::class, 'fetchHistory'])->middleware('auth:sanctum');