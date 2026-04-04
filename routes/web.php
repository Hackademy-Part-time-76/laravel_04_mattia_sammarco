<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViaggiController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/chi-siamo', function () {
    return view('chi-siamo');
});

Route::get('/servizi', function () {
    return view('servizi');
});
Route::get('/viaggi', [ViaggiController::class, 'destinazioni']);
Route::get('/viaggi/{slug}', [ViaggiController::class, 'show']);




