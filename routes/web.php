<?php

use App\Http\Controllers\Api\ConfiguracionController;
use App\Http\Controllers\Api\CotizacionController;
use App\Http\Controllers\Api\VentanasController;
use App\Http\Controllers\Pdf\CotizacionPdfClienteController;
use App\Http\Controllers\Pdf\CotizacionPdfController;
use App\Http\Controllers\Pdf\ICPerfilesYVidriosPdfController;
use App\Http\Controllers\PrecotizacionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }

    return redirect('/login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // bloqueamos la ruta de register
    Route::get('/register', function () {
        return view('auth.login');
    });
    // ruta de la calculadora
    Route::get('/dashboard', function () {
        return view('frontend.cotizacion.index');
    });

    // Ruta para la cotizacion
    Route::resource('cotizacion', CotizacionController::class);

    // // Ruta para las precotizaciones para los clientes
    // Route::resource('precotizacion', PrecotizacionController::class);

    // // Ruta para la cotizacion formal
    // Route::resource('cotizacion', CotizacionController::class);

    // Ruta para las configuraciones
    Route::resource('configuracion', ConfiguracionController::class);

    // Ruta para ver las cotizaciones de ventanas realizadas
    Route::resource('ventanas', VentanasController::class);

    // Ruta para el pdf de una cotizacion - general
    Route::get('/pdf/cotizacion/{cotizacion}', [CotizacionPdfController::class, 'generar_pdf'])
        ->name('pdf.cotizacion');

    // Ruta para el pdf de una cotizacion - para el cliente
    Route::get('/pdf/cotizacion_cliente/{cotizacion}', [CotizacionPdfClienteController::class, 'generar_pdf_cliente'])
        ->name('pdf.cotizacion_cliente');

    // Ruta para el pdf de los informes de corte de perfiles y vidrios
    Route::get('/pdf/ic_perfiles_vidrios/{cotizacion}', [ICPerfilesYVidriosPdfController::class, 'ic_perfiles_y_vidrios_pdf'])
        ->name('pdf.ic_perfiles_y_vidrios');
});
