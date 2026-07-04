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
                    Inicio
                </h2>

            </div>

        </div>
    </div>
</div>


<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">

                    <!-- card header -->
                    <div class="card-header">
                        <h3 class="card-title">Ingreso de Datos</h3>
                    </div>
                    <!-- end card header -->

                    <!-- llamamos al livewiere de calculadora -->
                    @livewire('cotizacion.cotizacion')

                    <!-- footer start -->
                    <div class="card-footer d-flex align-items-center">
                        <!-- footer -->
                    </div>
                    <!-- end footer -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection