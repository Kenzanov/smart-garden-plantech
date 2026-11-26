<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeviceApiController;
use App\Http\Controllers\Api\DeviceTelemetryController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/chatbot', [ChatbotController::class, 'api'])
    ->middleware('throttle:20,1')
    ->name('api.chatbot');

Route::prefix('device')->group(function () {
    Route::post('/telemetry', [DeviceTelemetryController::class, 'store'])
        ->middleware(['throttle:60,1', 'device.auth']); // 60 requests per minute
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/devices/{id}/latest', [DeviceApiController::class, 'latest']);
    Route::get('/devices/{id}/readings', [DeviceApiController::class, 'readings']);
    Route::get('/devices/{id}/watering-logs', [DeviceApiController::class, 'wateringLogs']);
    Route::put('/devices/{id}/settings', [DeviceApiController::class, 'updateSettings']);
    Route::post('/devices/{id}/commands', [DeviceApiController::class, 'sendCommand']);
    Route::get('/devices/{id}/commands/{commandId}', [DeviceApiController::class, 'commandStatus']);
});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::apiResource('users', AdminApiController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::apiResource('devices', AdminApiController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::get('/activity-logs', [AdminApiController::class, 'activityLogs']);
});
