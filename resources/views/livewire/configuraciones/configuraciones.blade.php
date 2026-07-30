<div>

    <div class="page-body">
        <div class="container-xl">

            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card">

                        <!-- card header -->
                        <div class="card-header">
                            <h2 class="card-title">Todas las Configuraciones</h2>
                        </div>
                        <!-- end card header -->

                        <!-- card body -->
                        <div class="card-body border-bottom py-3">

                            <h3>Configuraciones de Materia Prima</h3>

                            <!-- configuracion de materia prima -->
                            <livewire:configuraciones.body.perfileria />
                            <livewire:configuraciones.body.accesorios />
                            <livewire:configuraciones.body.revestimiento />

                            <hr>

                            <!-- configuracion de dolares -->
                            <livewire:configuraciones.body.cambiodolares />

                            <hr>

                            <!-- configuracion de mano de obra -->
                            <livewire:configuraciones.body.manoobra />
                            <!-- configuracion de porcentaje de incidencias -->
                            <livewire:configuraciones.body.porcentajeincidencias />

                            <hr>

                            <!-- descuentos l20 -->
                            <div class="row">
                                <div class="col-xl-6">
                                    <livewire:configuraciones.body.descuentosl20 />
                                </div>
                                <div class="col-xl-6">
                                    <livewire:configuraciones.body.descuentosvidriol20 />
                                </div>
                            </div>


                            <!-- descuentos l25 -->
                            <div class="row">
                                <div class="col-xl-6">
                                    <livewire:configuraciones.body.descuentosl25 />
                                </div>
                                <div class="col-xl-6">
                                    <livewire:configuraciones.body.descuentosvidriol25 />
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>