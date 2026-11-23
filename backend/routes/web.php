<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZoneController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('zones', ZoneController::class);
