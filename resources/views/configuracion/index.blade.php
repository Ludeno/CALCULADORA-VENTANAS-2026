@extends('tablar::page')

@section('content')

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">

                <!-- Page pre-title -->
                <div class="page-pretitle">
                    CALCULADORA L 20 - L 25
                </div>
                <h2 class="page-title">
                    Configuración
                </h2>

            </div>

        </div>
    </div>
</div>


<!-- Page body -->
<!-- llamamos al livewire -->
@livewire('configuraciones.configuraciones')

@endsection