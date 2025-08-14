<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GlobalTrackingController;
use App\Http\Controllers\AlfaScrapingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rastreamento', [GlobalTrackingController::class, 'form']);
Route::get('/alfa', [AlfaScrapingController::class, 'form']);
Route::get('/rastreamento/resultado', [GlobalTrackingController::class, 'rastrear']);
Route::get('/rastreamento/alfa/resultado', [AlfaScrapingController::class, 'buscar']);