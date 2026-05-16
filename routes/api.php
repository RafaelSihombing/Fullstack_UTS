<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EquipmentController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('equipment', EquipmentController::class);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('equipment', EquipmentController::class);

    Route::post('equipment/{id}/borrow', [EquipmentController::class, 'borrow']);
    Route::post('equipment/{id}/return', [EquipmentController::class, 'return']);

    Route::get('dashboard', [EquipmentController::class, 'dashboard']);
});