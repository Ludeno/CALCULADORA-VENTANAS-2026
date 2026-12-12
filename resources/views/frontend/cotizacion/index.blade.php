@extends('tablar::page')
@section('content')
<style>
/* ESTILOS SOLO PARA EL BODY DE COTIZACIONES.
   No se modifican los componentes Livewire ni sus eventos. */
.cotizacion-legible {
    --azul-titulo: #12366e;
    --azul-borde: #93b4da;
    font-size: 17px;
    line-height: 1.5;
}
.cotizacion-legible .page-pretitle { font-size: 15px; letter-spacing: .03em; white-space: nowrap; text-transform: uppercase; }
.cotizacion-legible .page-title { font-size: 27px; font-weight: 800; color: var(--azul-titulo); }
.cotizacion-legible .card { border: 1px solid #cbd5e1; }
.cotizacion-legible .card-header { padding: 17px 20px; }
.cotizacion-legible .card-title { font-size: 21px; font-weight: 800; color: var(--azul-titulo); }
.cotizacion-legible .card-body { padding: 20px; }
.cotizacion-legible h2, .cotizacion-legible h3,
.cotizacion-legible h4, .cotizacion-legible h5 {
    line-height: 1.35;
}
.cotizacion-legible h3 { font-size: 21px; font-weight: 800; }
.cotizacion-legible h4, .cotizacion-legible h5 { font-size: 18px; font-weight: 750; }
.cotizacion-legible label,
.cotizacion-legible .form-label {
    font-size: 17px !important;
    font-weight: 700;
    color: #17346b;
    margin-bottom: 7px;
}
.cotizacion-legible input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.cotizacion-legible select,
.cotizacion-legible textarea,
.cotizacion-legible .form-control,
.cotizacion-legible .form-select {
    min-height: 48px;
    font-size: 17px !important;
    line-height: 1.4;
    border: 1.5px solid #8ea8c5;
    border-radius: 6px;
    padding: 9px 11px;
    max-width: 100%;
    /* No cambiamos background-color: conserva amarillo y naranja originales. */
}
.cotizacion-legible input:focus,
.cotizacion-legible select:focus,
.cotizacion-legible textarea:focus {
    border-color: #1d4ed8 !important;
    outline: 2px solid #93c5fd;
    outline-offset: 1px;
    box-shadow: 0 0 0 3px rgba(29, 78, 216, .12);
}
.cotizacion-legible .btn {
    min-height: 46px;
    padding: 10px 16px;
    font-size: 17px !important;
    font-weight: 700;
    line-height: 1.3;
    white-space: normal;
}
.cotizacion-legible .btn i { font-size: 21px; vertical-align: middle; }
.cotizacion-legible .table-responsive {
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.cotizacion-legible table {
    font-size: 16px;
    line-height: 1.45;
}
.cotizacion-legible table th,
.cotizacion-legible table td {
    padding: 10px 9px;
    vertical-align: middle;
}
.cotizacion-legible table th { font-weight: 800; }
/* Las tablas anchas se desplazan horizontalmente en vez de comprimir campos. */
.cotizacion-legible table input,
.cotizacion-legible table select {
    min-width: 105px;
}
.cotizacion-legible .alert {
    font-size: 16px;
    line-height: 1.5;
    padding: 13px 15px;
}
.cotizacion-legible .text-danger,
.cotizacion-legible .invalid-feedback { font-size: 15px; }
@media (max-width: 991.98px) {
    .cotizacion-legible .card-body { padding: 14px; }
    .cotizacion-legible .page-title { font-size: 24px; }
    .cotizacion-legible .card-title { font-size: 20px; }
    .cotizacion-legible table { font-size: 15px; }
}
@media (max-width: 575.98px) {
    .cotizacion-legible .container-xl { padding-left: 10px; padding-right: 10px; }
    .cotizacion-legible .card-body { padding: 12px; }
    .cotizacion-legible .card-header { padding: 14px; }
    .cotizacion-legible .btn { min-height: 48px; }
    .cotizacion-legible .table-responsive { overflow-x: auto; }
}
@media (prefers-reduced-motion: reduce) {
    .cotizacion-legible * { scroll-behavior: auto !important; }
}
</style>

<div class="cotizacion-legible">
    <!-- Page header: estructura original -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                    </div>
                    <h2 class="page-title">
                        CALCULADORA L20 - L25
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Page body: estructura original -->
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Ingreso de Datos</h3>
                        </div>

                        <!-- Se conserva Livewire original, sin cambiar sus campos ni lógica -->
                        @livewire('cotizacion.cotizacion')

                        <div class="card-footer d-flex align-items-center">
                            <!-- footer original -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
