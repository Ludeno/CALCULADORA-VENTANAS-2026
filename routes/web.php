<?php

use App\Http\Controllers\ArchivoSistemaController;
use App\Http\Controllers\Api\ConfiguracionController;
use App\Http\Controllers\Api\CotizacionController;
use App\Http\Controllers\Api\VentanasController;
use App\Http\Controllers\CuentaCentralController;
use App\Http\Controllers\InformesController;
use App\Http\Controllers\Pdf\CotizacionPdfClienteController;
use App\Http\Controllers\Pdf\CotizacionPdfController;
use App\Http\Controllers\Pdf\ICPerfilesYVidriosPdfController;
use App\Http\Controllers\SeguimientoImprimirController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// RUTA PRINCIPAL

Route::get('/', function () {

    return redirect()->route(
        session()->has('ludeno_token')
            ? 'inicio'
            : 'login'
    );

})->name('entrada');

// INICIO DE SESION

Route::get('/login', [
    CuentaCentralController::class,
    'login',
])->name('login');

Route::post('/login', [
    CuentaCentralController::class,
    'entrar',
])
    ->middleware('throttle:5,1')
    ->name('login.enviar');

// CERRAR SESION

Route::post('/logout', [
    CuentaCentralController::class,
    'salir',
])->name('logout');

// IMAGENES DEL SISTEMA

Route::get(
    '/archivos-sistema/{ruta}',
    ArchivoSistemaController::class
)
    ->where('ruta', '.*')
    ->name('archivos.sistema');

// PAGINA PRINCIPAL SEGUN EL ROL

Route::get('/inicio', function () {

    if (Auth::user()->rol === 'superadministrador') {

        return redirect()->route('superadmin.panel');

    }

    if (Auth::user()->rol === 'administrador') {
        return view('frontend.inicio.index');
    }

    return view('roles.portal', [
        'modo' => 'inicio',
    ]);

})->name('inicio');

// PERFIL PERSONAL

Route::get('/perfil', [
    CuentaCentralController::class,
    'perfil',
])->name('profile.show');

Route::post('/perfil', [
    CuentaCentralController::class,
    'guardarPerfil',
])->name('perfil.guardar');

// COTIZACIONES DE SOLO LECTURA

Route::get('/portal/cotizaciones', [
    CuentaCentralController::class,
    'cotizaciones',
])->name('portal.cotizaciones');

Route::get('/portal/cotizaciones/{id}', [
    CuentaCentralController::class,
    'detalle',
])
    ->whereNumber('id')
    ->name('portal.detalle');

Route::get('/portal/pdf/{id}', [
    CuentaCentralController::class,
    'pdf',
])
    ->whereNumber('id')
    ->name('portal.pdf');

// ADMINISTRACION DE USUARIOS

Route::get('/usuarios', [
    CuentaCentralController::class,
    'usuarios',
])->name('roles.usuarios');

Route::post('/usuarios/{id?}', [
    CuentaCentralController::class,
    'guardarUsuario',
])
    ->whereNumber('id')
    ->name('roles.usuarios.guardar');

// MODULOS ADMINISTRATIVOS

Route::get('/dashboard', function () {

    return view('frontend.cotizacion.index');

})->name('dashboard');

// COTIZACIONES

Route::resource(
    'cotizacion',
    CotizacionController::class
);

// CONFIGURACIONES

Route::resource(
    'configuracion',
    ConfiguracionController::class
);

// COTIZACIONES DE VENTANAS

Route::resource(
    'ventanas',
    VentanasController::class
);

// PDF GENERAL

Route::get('/pdf/cotizacion/{cotizacion}', [
    CotizacionPdfController::class,
    'generar_pdf',
])->name('pdf.cotizacion');

// PDF COMERCIAL

Route::get('/pdf/cotizacion_cliente/{cotizacion}', [
    CotizacionPdfClienteController::class,
    'generar_pdf_cliente',
])->name('pdf.cotizacion_cliente');

// PDF DE PERFILES Y VIDRIOS

Route::get('/pdf/ic_perfiles_vidrios/{cotizacion}', [
    ICPerfilesYVidriosPdfController::class,
    'ic_perfiles_y_vidrios_pdf',
])->name('pdf.ic_perfiles_y_vidrios');

// PDF DE PERFILES

Route::get('/pdf/ic_perfiles/{cotizacion}', [
    ICPerfilesYVidriosPdfController::class,
    'ic_perfiles_pdf',
])->name('pdf.ic_perfiles');

// PDF DE VIDRIOS

Route::get('/pdf/ic_vidrios/{cotizacion}', [
    ICPerfilesYVidriosPdfController::class,
    'ic_vidrios_pdf',
])->name('pdf.ic_vidrios');

// INFORMES

Route::get('/informes', [
    InformesController::class,
    'index',
])->name('informes.index');

// SEGUIMIENTO

Route::view(
    '/seguimiento',
    'frontend.seguimiento.index'
)->name('seguimiento.index');

// SOLICITUD DE MATERIAL

Route::get('/solicitudes', function () {

    return view('solicitudes.index');

})->name('solicitudes.index');

// CENTRO DE IMPRESION

Route::view(
    '/imprimir',
    'frontend.imprimir.index'
)->name('imprimir');

Route::view(
    '/imprimir/documentos',
    'frontend.imprimir.documentos'
)->name('imprimir.documentos');

// PERSONALIZACION DEL SISTEMA

Route::get(
    '/personalizacion-sistema/{seccion?}',

    function (string $seccion = 'inicio') {

        return view(
            'frontend.personalizacion.index',
            compact('seccion')
        );
    }
)
    ->where(
        'seccion',
        'inicio|datos-empresa|logo-identidad|contacto-ubicacion|apariencia'
    )
    ->name('personalizacion.sistema');

// IMPRIMIR SEGUIMIENTO

Route::get(
    '/seguimiento/imprimir',
    SeguimientoImprimirController::class
)->name('seguimiento.imprimir');
require __DIR__.'/superadministrador.php';
