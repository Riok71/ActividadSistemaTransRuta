<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviaToconasDestinosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/destinos/crear', [DeviaToconasDestinosController::class, 'create'])
    ->name('devia.destinos.create');

Route::post('/destinos', [DeviaToconasDestinosController::class, 'store'])
    ->name('devia.destinos.store');