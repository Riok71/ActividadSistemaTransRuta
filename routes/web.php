<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviaToconasDestinosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/devia_toconas/destinos/crear', [DeviaToconasDestinosController::class, 'DeviaToconasCrearDestino'])
    ->name('devia_toconas.destinos.crear');

Route::post('/devia_toconas/destinos/guardar', [DeviaToconasDestinosController::class, 'DeviaToconasGuardarDestino'])
    ->name('devia_toconas.destinos.guardar');