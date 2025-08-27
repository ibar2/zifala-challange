<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DistanceController;
use App\Http\Controllers\SSEController;

Route::get('/countries', [CountryController::class, 'index']);
Route::post('/distances', [DistanceController::class, 'compute']);
Route::post('/download-csv', [DistanceController::class, 'downloadCsv']);
Route::get('/stream/distances', [SSEController::class, 'stream']);


