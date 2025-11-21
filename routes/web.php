<?php

use App\Http\Controllers\CalculadoraController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\PrecotizacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // ruta de la calculadora
    Route::get('/dashboard', function () {
        return view('calculadora.index');
    });

    // Ruta para la calculadora 
    Route::resource('calculadora', CalculadoraController::class);

    // Ruta para las precotizaciones para los clientes
    Route::resource('precotizacion', PrecotizacionController::class);

    // Ruta para la cotizacion formal
    Route::resource('cotizacion', CotizacionController::class);

    // Ruta para las configuraciones
    Route::resource('configuracion', ConfiguracionController::class);
});

