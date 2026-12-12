@extends('tablar::page')

@section('content')

<style>
    .inf-pag { --a1:#091d3e; --a2:#102f65; --a3:#17418b; --a4:#1e52a5; --a5:#2563bd; --a7:#8ac9ed; --a8:#d4e6f7; --a9:#eaf3fc; --a10:#f6fafe; }

    /* Encabezado */
    .inf-pag .page-pretitle { color: var(--a4); font-weight: 700; }
    .inf-pag .page-title { color: var(--a2); }
    .inf-pag .page-title i { color: var(--a5); }

    /* Marco principal */
    .inf-pag .inf-marco { border: 1px solid var(--a7); border-radius: 14px; overflow: hidden; }

    /* Pestañas */
    .inf-pag .inf-tabs { display: flex; gap: 10px; flex-wrap: wrap; border: 0; margin-bottom: 1.5rem; }
    .inf-pag .inf-tabs .nav-link {
        display: flex; align-items: center; gap: 12px; text-align: left;
        background: var(--a9); color: var(--a3);
        border: 1px solid var(--a8); border-radius: 12px; padding: 10px 18px; min-width: 260px;
        transition: background .15s, color .15s, border-color .15s;
    }
    .inf-pag .inf-tabs .nav-link:hover { background: var(--a8); color: var(--a2); border-color: var(--a7); }
    .inf-pag .inf-tabs .nav-link .ico {
        width: 40px; height: 40px; border-radius: 10px; background: #fff; color: var(--a4);
        display: flex; align-items: center; justify-content: center; font-size: 22px; flex: 0 0 auto;
    }
    .inf-pag .inf-tabs .nav-link .tit { display: block; font-weight: 800; font-size: 16px; line-height: 1.2; }
    .inf-pag .inf-tabs .nav-link .sub { display: block; font-size: 12px; opacity: .85; font-weight: 500; }
    .inf-pag .inf-tabs .nav-link.active {
        background: linear-gradient(90deg, var(--a2), var(--a4)); color: #fff; border-color: var(--a2);
        box-shadow: 0 4px 10px rgba(16, 47, 101, .25);
    }
    .inf-pag .inf-tabs .nav-link.active .ico { background: rgba(255, 255, 255, .18); color: #fff; }
</style>

<div class="inf-pag">

    <!-- ENCABEZADO -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        CALCULADORA L20 - L25
                    </div>

                    <h2 class="page-title fs-1 fw-bold">
                        <i class="ti ti-report-analytics me-2"></i>
                        Informes
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="page-body">
        <div class="container-xl">

            <div class="card shadow-sm inf-marco">

                <div class="card-body p-4">

                    <!-- PESTAÑAS -->
                    <ul class="nav inf-tabs"
                        id="informesTabs"
                        role="tablist">

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link active"
                                id="cotizaciones-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#informes-cotizaciones"
                                type="button"
                                role="tab"
                                aria-controls="informes-cotizaciones"
                                aria-selected="true">

                                <span class="ico"><i class="ti ti-file-invoice"></i></span>
                                <span>
                                    <span class="tit">Informes de cotizaciones</span>
                                    <span class="sub">Cotizaciones y sus PDF</span>
                                </span>

                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link"
                                id="cortes-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#informes-cortes"
                                type="button"
                                role="tab"
                                aria-controls="informes-cortes"
                                aria-selected="false">

                                <span class="ico"><i class="ti ti-ruler-measure"></i></span>
                                <span>
                                    <span class="tit">Informes de cortes</span>
                                    <span class="sub">Cortes de perfiles y vidrios</span>
                                </span>

                            </button>
                        </li>

                    </ul>

                    <!-- CONTENIDO DE PESTAÑAS -->
                    <div class="tab-content" id="informesTabsContent">

                        <!-- INFORMES DE COTIZACIONES -->
                        <div
                            class="tab-pane fade show active"
                            id="informes-cotizaciones"
                            role="tabpanel"
                            aria-labelledby="cotizaciones-tab">

                            @livewire('informes.lista-cotizaciones', ['modo' => 'cotizaciones'])

                        </div>

                        <!-- INFORMES DE CORTES -->
                        <div
                            class="tab-pane fade"
                            id="informes-cortes"
                            role="tabpanel"
                            aria-labelledby="cortes-tab">

                            @livewire('informes.lista-cotizaciones', ['modo' => 'cortes'])

                        </div>

                    </div>
                    <!-- FIN DE PESTAÑAS -->

                </div>

            </div>

        </div>
    </div>

</div>

@endsection