<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViaggiController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome'); // 

Route::get('/chi-siamo', function () {
    return view('chi-siamo');
})->name('chi-siamo'); 

Route::get('/servizi', function () {
    return view('servizi');
})->name('servizi');

Route::get('/viaggi', [ViaggiController::class, 'destinazioni'])->name('viaggi');

Route::get('/contatti', [ViaggiController::class, 'contact'])->name('contatti');
Route::post('/invia-contatto', [ViaggiController::class, 'send'])->name('sendform');



