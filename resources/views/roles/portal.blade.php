@extends('tablar::page')

@section('title', 'Portal LUDENO')

@section('content')

@php
    $f = fn ($n) => number_format((float) $n, 2, ',', '.');

    $cliente = fn ($c) => trim(
        preg_replace(
            '/(\s+-)+\s*$/u',
            '',
            ($c['clientes']['nombre'] ?? '') . ' ' .
            ($c['clientes']['apellido_paterno'] ?? '') . ' ' .
            ($c['clientes']['apellido_materno'] ?? '')
        )
    ) ?: '-';
@endphp

<style>
    .portal-card {
        background: #fff;
        border: 1px solid #8ac9ed;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .portal-header {
        background: linear-gradient(90deg, #102f65, #2563bd);
        color: white;
        padding: 20px;
    }

    .portal-header h3 {
        margin: 0;
        font-weight: 800;
    }

    .portal-body {
        padding: 24px;
        color: #102f65;
    }

    .portal-tabla {
        width: 100%;
        border-collapse: collapse;
    }

    .portal-tabla th {
        background: #17418b;
        color: white;
        padding: 14px;
        white-space: nowrap;
    }

    .portal-tabla td {
        padding: 14px;
        border: 1px solid #8ac9ed;
        vertical-align: middle;
    }

    .portal-tabla tbody tr:nth-child(even) td {
        background: #f3f8fd;
    }

    .portal-tabla tbody tr:hover td {
        background: #eaf3fc;
    }

    .portal-btn {
        background: #17418b;
        color: white;
        border: 1px solid #17418b;
        border-radius: 8px;
        font-weight: 700;
    }

    .portal-btn:hover {
        background: #102f65;
        color: white;
    }

    .portal-sec {
        background: white;
        color: #17418b;
        border: 1px solid #17418b;
        border-radius: 8px;
        font-weight: 700;
    }

    .portal-sec:hover {
        background: #eaf3fc;
        color: #102f65;
    }

    .portal-total {
        background: #102f65;
        color: white;
        font-size: 24px;
        font-weight: 800;
        border-radius: 10px;
        padding: 18px;
        text-align: right;
    }

    .portal-opcion {
        background: #f6fafe;
        border: 1px solid #8ac9ed;
        border-radius: 12px;
        padding: 24px;
        height: 100%;
    }

    .portal-opcion > i {
        color: #2563bd;
        font-size: 36px;
    }

    .portal-acciones {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
</style>

<div class="page-body">
    <div class="container-xl">

        {{-- INICIO DEL CLIENTE --}}

        @if($modo === 'inicio')

            <div class="portal-card">

                <div class="portal-header">
                    <h3>
                        Bienvenido, {{ auth()->user()->name }}
                    </h3>

                    <p class="mb-0 mt-2">
                        Portal de consulta LUDENO
                    </p>
                </div>

                <div class="portal-body">

                    <h2>Calculadora de ventanas L20 - L25</h2>

                    <p class="text-muted">
                        Consulte las cotizaciones aprobadas
                        y sus documentos comerciales.
                    </p>

                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-1"></i>
                        Su cuenta tiene acceso de solo lectura.
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="portal-opcion">

                                <i class="ti ti-file-invoice"></i>

                                <h3 class="mt-3">
                                    Cotizaciones aprobadas
                                </h3>

                                <p>
                                    Consulte dimensiones,
                                    cantidades e importes comerciales.
                                </p>

                                <a href="{{ route('portal.cotizaciones') }}"
                                   class="btn portal-btn">
                                    Ver cotizaciones
                                </a>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="portal-opcion">

                                <i class="ti ti-user"></i>

                                <h3 class="mt-3">
                                    Mi perfil
                                </h3>

                                <p>
                                    Cambie su nombre personal
                                    o su contraseña.
                                </p>

                                <a href="{{ route('profile.show') }}"
                                   class="btn portal-btn">
                                    Ver mi perfil
                                </a>

                            </div>
                        </div>

                    </div>

                </div>
            </div>

        {{-- LISTADO DE COTIZACIONES --}}

        @elseif($modo === 'lista')

            <div class="portal-card">

                <div class="portal-header">

                    <h3>
                        <i class="ti ti-file-check me-1"></i>
                        Cotizaciones aprobadas
                    </h3>

                    <p class="mb-0 mt-2">
                        Todas las cotizaciones disponibles
                        para consulta.
                    </p>

                </div>

                <div class="portal-body">

                    <div class="row g-2 mb-4">

                        <div class="col-md-8">

                            <label class="form-label fw-bold">
                                Buscar cotización
                            </label>

                            <input type="search"
                                   id="buscarCotizacion"
                                   class="form-control"
                                   placeholder="Nombre o número de cotización">

                        </div>

                        <div class="col-md-4 d-flex align-items-end">

                            <button type="button"
                                    id="limpiarBusqueda"
                                    class="btn portal-sec w-100">

                                <i class="ti ti-eraser me-1"></i>
                                Limpiar

                            </button>

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="portal-tabla">

                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th class="text-end">Total Bs</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($cotizaciones as $c)

                                    <tr data-cotizacion>

                                        <td class="fw-bold">
                                            {{ $c['id_cotizacion'] }}
                                        </td>

                                        <td>
                                            {{ !empty($c['created_at'])
                                                ? \Carbon\Carbon::parse(
                                                    $c['created_at']
                                                )->setTimezone(
                                                    'America/La_Paz'
                                                )->format('d/m/Y H:i')
                                                : '-' }}
                                        </td>

                                        <td>
                                            {{ $cliente($c) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-green-lt">
                                                Aprobada
                                            </span>
                                        </td>

                                        <td class="text-end fw-bold">
                                            {{ $f($c['total_bs'] ?? 0) }}
                                        </td>

                                        <td>

                                            <div class="portal-acciones">

                                                <a href="{{ route(
                                                    'portal.detalle',
                                                    ['id' => $c['id_cotizacion']]
                                                ) }}"
                                                   class="btn portal-sec btn-sm">

                                                    <i class="ti ti-eye me-1"></i>
                                                    Ver

                                                </a>

                                                <a href="{{ route(
                                                    'portal.pdf',
                                                    ['id' => $c['id_cotizacion']]
                                                ) }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="btn portal-btn btn-sm">

                                                    <i class="ti ti-file-type-pdf me-1"></i>
                                                    PDF comercial

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6"
                                            class="text-center text-muted py-4">

                                            No hay cotizaciones disponibles.

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <p class="text-muted mt-3 mb-0">
                        {{ count($cotizaciones) }}
                        cotizaciones disponibles.
                    </p>

                </div>
            </div>

        {{-- DETALLE DE COTIZACION --}}

        @elseif($modo === 'detalle')

            <div class="portal-card">

                <div class="portal-header">

                    <h3>
                        Cotización N° {{ $datos['id_cotizacion'] }}
                    </h3>

                </div>

                <div class="portal-body">

                    <div class="portal-acciones mb-4">

                        <a href="{{ route('portal.cotizaciones') }}"
                           class="btn portal-sec">

                            <i class="ti ti-arrow-left me-1"></i>
                            Volver a cotizaciones

                        </a>

                        <a href="{{ route(
                            'portal.pdf',
                            ['id' => $datos['id_cotizacion']]
                        ) }}"
                           target="_blank"
                           rel="noopener"
                           class="btn portal-btn">

                            <i class="ti ti-printer me-1"></i>
                            Ver e imprimir PDF

                        </a>

                    </div>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Cliente
                            </label>

                            <div class="form-control bg-light">
                                {{ $cliente($datos) }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Estado
                            </label>

                            <div class="form-control bg-light">
                                Aprobada
                            </div>

                        </div>

                    </div>

                    <h3>Detalle de ventanas</h3>

                    <div class="table-responsive">

                        <table class="portal-tabla">

                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Descripción</th>
                                    <th>Alto (m)</th>
                                    <th>Ancho (m)</th>
                                    <th>Cantidad</th>
                                    <th class="text-end">Importe Bs</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($datos['ventanas'] as $i => $v)

                                    @php
                                        $inf = $v['informe_de_presupuesto'] ?? [];
                                        $dim = $inf['dimension_de_la_ventana'] ?? [];
                                    @endphp

                                    <tr>

                                        <td>{{ $i + 1 }}</td>

                                        <td>Ventana corrediza</td>

                                        <td>
                                            {{ $f($dim['alto'] ?? 0) }}
                                        </td>

                                        <td>
                                            {{ $f($dim['ancho'] ?? 0) }}
                                        </td>

                                        <td>
                                            {{ $inf['cantidad'] ?? '-' }}
                                        </td>

                                        <td class="text-end">
                                            {{ $f($inf['precio_unitario_bs'] ?? 0) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6"
                                            class="text-center text-muted">

                                            Sin ventanas registradas.

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="portal-total mt-4">
                        TOTAL: Bs {{ $f($datos['total_bs'] ?? 0) }}
                    </div>

                    <p class="text-muted mt-3">
                        Importe comercial guardado de la cotización.
                    </p>

                </div>
            </div>

        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const buscar = document.getElementById('buscarCotizacion');
    const limpiar = document.getElementById('limpiarBusqueda');

    if (!buscar || !limpiar) {
        return;
    }

    function filtrar() {

        const texto = buscar.value.toLowerCase().trim();

        document.querySelectorAll('[data-cotizacion]')
            .forEach(function (fila) {

                fila.hidden = !fila.textContent
                    .toLowerCase()
                    .includes(texto);

            });
    }

    buscar.addEventListener('input', filtrar);

    limpiar.addEventListener('click', function () {

        buscar.value = '';

        filtrar();

    });

});
</script>

@endsection