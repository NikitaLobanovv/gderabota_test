<?php

use App\Http\Controllers\GeocodingController;
use Illuminate\Support\Facades\Route;

Route::get('/',  [GeocodingController::class, 'index'])->name('geocoding.index');
Route::post('/', [GeocodingController::class, 'search'])->name('geocoding.search');