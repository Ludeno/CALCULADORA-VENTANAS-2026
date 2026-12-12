@extends('tablar::page')

@section('content')

<style>
    .seg-pag { --a2:#102f65; --a4:#1e52a5; --a5:#2563bd; --a7:#8ac9ed; }
    .seg-pag .page-pretitle { color: var(--a4); font-weight: 700; }
    .seg-pag .page-title { color: var(--a2); }
    .seg-pag .page-title i { color: var(--a5); }
    .seg-pag .seg-marco { border: 1px solid var(--a7); border-radius: 14px; overflow: hidden; }
</style>

<div class="seg-pag">

    <!-- ENCABEZADO -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        CALCULADORA L20 - L25
                    </div>

                    <h2 class="page-title fs-1 fw-bold">
                        <i class="ti ti-address-book me-2"></i>
                        Seguimiento de clientes
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="page-body">
        <div class="container-xl">

            <div class="card shadow-sm seg-marco">
                <div class="card-body p-4">

                    <livewire:seguimiento.lista-seguimiento />

                </div>
            </div>

        </div>
    </div>

</div>

@endsection