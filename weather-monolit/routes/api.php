<?php

use App\Http\Controllers\Api\MapController;
use App\Http\Controllers\Api\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/weather', [WeatherController::class, 'search']);
Route::get('/cities', [WeatherController::class, 'suggestCities']);
Route::get('/weather/by-coordinates', [WeatherController::class, 'weatherByCoordinates']);

Route::get('/maps/base-tile/{z}/{x}/{y}', [MapController::class, 'baseMapTile']);
Route::get('/maps/radar-frames', [MapController::class, 'radarFrames']);
Route::get('/maps/radar-tile/{z}/{x}/{y}', [MapController::class, 'radarTile']);
