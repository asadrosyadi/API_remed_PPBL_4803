<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::get('sensor', [SensorController::class, 'index']);
Route::get('sensor/{id}', [SensorController::class, 'show'])->whereNumber('id');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    Route::middleware('role:admin')->group(function () {
        Route::post('sensor', [SensorController::class, 'store']);
        Route::patch('sensor/{id}', [SensorController::class, 'update'])->whereNumber('id');
        Route::delete('sensor/{id}', [SensorController::class, 'destroy'])->whereNumber('id');
    });

    Route::get('laporan', [LaporanController::class, 'index']);
    Route::post('laporan', [LaporanController::class, 'store'])->middleware('role:petani');
    Route::match(['POST', 'PATCH'], 'laporan/{id}', [LaporanController::class, 'update'])->whereNumber('id');
    Route::delete('laporan/{id}', [LaporanController::class, 'destroy'])->whereNumber('id');
});
