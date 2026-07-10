<div>

    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Cotizaciones</h3>
                        <p class="text-secondary m-0">Ventanas</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton de añadir -->
                            <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <i class="ti ti-plus"></i>
                                Realizar Nueva Cotización
                            </a>

                            <!-- form - window -->
                            <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">
                            </a>
                            <!-- end form -->

                            <!-- end de boton de añadir -->

                        </div>
                    </div>
                    <!-- end nav card -->

                </div>
            </div>
            <div id="advanced-table">

                <!-- body card -->
                <div class="table-responsive">
                    <table class="table table-vcenter card-table ">
                        <thead>
                            <tr>
                                <th rowspan="2">Item</th>
                                <th colspan="2">Dimencion de la ventana</th>
                                <th rowspan="2">Cantidad</th>
                                <th rowspan="2">Subtotal Bs</th>
                                <th rowspan="2">Acciones</th>
                            </tr>
                            <tr>
                                <th>Alto(cm)</th>
                                <th>Ancho(cm)</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- los resultados aca -->
                            @foreach($presupuesto as $ventana)
                            <tr>
                                <td>

                                </td>
                                <td>
                                    {{ $ventana['informe_de_presupuesto']['dimension_de_la_ventana']['alto'] }}
                                </td>
                                <td>
                                    {{ $ventana['informe_de_presupuesto']['dimension_de_la_ventana']['ancho'] }}
                                </td>
                                <td>
                                    {{ $ventana['informe_de_presupuesto']['cantidad'] }}
                                </td>
                                <td>
                                    {{ number_format($ventana['informe_de_presupuesto']['precio_unitario_bs'], 2) }} Bs
                                </td>
                                <td>
                                    <select class="form-select" aria-label="Default select example">
                                        <option value="1">Editar</option>
                                        <option value="2">Eliminar</option>
                                        <option value="3">Ver Computos Metricos</option>
                                        <option value="4">ver P</option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                            <!-- fin de los resultados -->

                            <!-- los totales aca -->
                            <tr>
                            <tr>
                                <td colspan="4" style="text-align: end;">Costo total en Bolivianos</td>
                                <td>{{ number_format($total, 2) }} Bs</td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align: end;">Costo total en Dolares</td>
                                <td></td>
                            </tr>
                            <!-- fin de los totales -->

                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- end body card -->

                <!-- footer card -->
                <div class="card-footer d-flex align-items-center">

                    <!-- boton para imprimir e guardar -->
                    <a href="#" class="btn btn-primary d-none d-sm-inline-block m-2" wire:click="guardar_cotizaciones">
                        <i class="ti ti-printer"></i>
                        Guardar e Imprimir
                    </a>

                    <!-- boton para compartir directamente -->
                    <a href="#" class="btn btn-primary d-none d-sm-inline-block m-2">

                        <i class="ti ti-share"></i>
                        Compartir directamente
                    </a>

                    <!-- boton para ver todos los computos metricos y p de todas las ventanas -->
                    <a href="#" class="btn btn-primary d-none d-sm-inline-block m-2">
                        <i class="ti ti-clipboard"></i>
                        Ver todos los C.M. y P.
                    </a>

                </div>
                <!-- end footer card -->

            </div>
        </div>
    </div>

    <!-- formulario -->
    <div class="card-body border-bottom py-3">

        <div class="row">
            <h3>Formulario de Clientes</h3>

            <!-- formulario -->
            <div class="row">
                <!-- ci -->
                <div class="mb-3 col-xl-4">
                    <label class="form-label">CI</label>
                    <input type="text" class="form-control" wire:model="ci">
                    @error('ci') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <!-- nombre -->
                <div class="mb-3 col-xl-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" wire:model="nombre">
                    @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <!-- apellido paterno -->
                <div class="mb-3 col-xl-6">
                    <label class="form-label">Apellido paterno</label>
                    <input type="text" class="form-control" wire:model="apellido_paterno">
                    @error('apellido_paterno') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <!-- apellido materno -->
                <div class="mb-3 col-xl-6">
                    <label class="form-label">Apellido materno</label>
                    <input type="text" class="form-control" step="0" wire:model="apellido_materno">
                    @error('apellido_materno') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <!-- celular -->
                <div class="mb-3 col-xl-4">
                    <label class="form-label">Celular</label>
                    <input type="number" class="form-control" wire:model="celular">
                    @error('celular') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

            </div>

        </div>

    </div>
    <!-- end formulario -->

</div>