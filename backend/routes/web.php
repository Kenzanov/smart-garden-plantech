<?php

use App\Http\Controllers\Admin\KelolaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/chatbot', [ChatbotController::class, 'web'])
    ->middleware('throttle:20,1')
    ->name('chatbot');

Route::resource('zones', ZoneController::class);

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/daftar', [RegisterController::class, 'show'])->name('register')->middleware('guest');
Route::post('/daftar', [RegisterController::class, 'register'])->name('register.post')->middleware('guest', 'throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/riwayat', [DashboardController::class, 'riwayat'])->name('riwayat');
    Route::get('/api/riwayat/chart/{idDevice}', [DashboardController::class, 'getChartData'])->name('api.riwayat.chart');

    Route::get('/pengaturan', [DashboardController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan/{idDevice}', [DashboardController::class, 'updatePengaturan'])->name('pengaturan.update');

    Route::get('/api/device/{idDevice}/data', [DashboardController::class, 'getDeviceData'])->name('api.device.data');
    Route::post('/api/device/{idDevice}/command', [DashboardController::class, 'sendCommand'])->name('api.device.command');

    Route::middleware('admin')->group(function () {
        Route::get('/kelola', [KelolaController::class, 'index'])->name('admin.kelola');

        Route::get('/kelola/users', [KelolaController::class, 'users'])->name('admin.users');
        Route::post('/kelola/users', [KelolaController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/kelola/users/{idUser}', [KelolaController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/kelola/users/{idUser}', [KelolaController::class, 'destroyUser'])->name('admin.users.destroy');

        Route::get('/kelola/devices', [KelolaController::class, 'devices'])->name('admin.devices');
        Route::post('/kelola/devices', [KelolaController::class, 'storeDevice'])->name('admin.devices.store');
        Route::put('/kelola/devices/{idDevice}', [KelolaController::class, 'updateDevice'])->name('admin.devices.update');
        Route::post('/kelola/devices/{idDevice}/regenerate-api-key', [KelolaController::class, 'regenerateApiKey'])->name('admin.devices.regenerate-api-key');
        Route::delete('/kelola/devices/{idDevice}', [KelolaController::class, 'destroyDevice'])->name('admin.devices.destroy');

        Route::get('/kelola/activity-logs', [KelolaController::class, 'activityLogs'])->name('admin.activity-logs');
    });
});
