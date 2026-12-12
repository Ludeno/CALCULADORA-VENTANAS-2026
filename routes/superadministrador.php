<?php

use App\Http\Controllers\SuperadministradorController;
use Illuminate\Support\Facades\Route;

Route::prefix('superadministrador')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/', [
            SuperadministradorController::class,
            'index',
        ])->name('panel');

        // REGISTRAR EMPRESA

        Route::post('/empresas', [
            SuperadministradorController::class,
            'guardarEmpresa',
        ])->name('empresas.guardar');

        // REGISTRAR PAGO Y RENOVACION

        Route::post('/empresas/{id}/renovar', [
            SuperadministradorController::class,
            'renovar',
        ])
            ->whereNumber('id')
            ->name('empresas.renovar');

        // HABILITAR O SUSPENDER EMPRESA

        Route::patch('/empresas/{id}/estado', [
            SuperadministradorController::class,
            'estado',
        ])
            ->whereNumber('id')
            ->name('empresas.estado');

        // HISTORIAL DE PAGOS

        Route::get('/empresas/{id}/pagos', [
            SuperadministradorController::class,
            'pagos',
        ])
            ->whereNumber('id')
            ->name('pagos');

    });