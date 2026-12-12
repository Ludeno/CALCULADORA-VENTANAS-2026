@extends('tablar::page')

@section('content')

<!-- ENCABEZADO -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    CALCULADORA L20 - L25
                </div>

                <h2 class="page-title fs-1 fw-bold">
                    <i class="ti ti-clipboard-list me-2"></i>
                    Solicitud de material
                </h2>
            </div>
        </div>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL -->
<div class="page-body">
    <div class="container-xl">
        @livewire('solicitudes.solicitudes')
    </div>
</div>

@endsection