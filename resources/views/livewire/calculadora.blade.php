<div>

    <!-- card body -->
    <div class="card-body border-bottom py-3">

        <div class="row">
            <!-- creamos el formulario para subir datos -->
            <div class="col-xl-4">
                <h3>Formulario de Cotizaciones</h3>
                <form wire:submit.prevent="insertarVentana">
                    <!-- alto -->
                    <div class="mb-3">
                        <label class="form-label">Alto(cm)</label>
                        <input type="number" class="form-control" step="0.01" wire:model="alto">
                        @error('alto') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- ancho -->
                    <div class="mb-3">
                        <label class="form-label">Ancho(cm)</label>
                        <input type="number" class="form-control" step="0.01" wire:model="ancho">
                        @error('ancho') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- cantidad de hojas -->
                    <div class="mb-3">
                        <label class="form-label">Cantidad de Hojas</label>
                        <select class="form-select" wire:model="cantidad_hojas">
                            <option value="2"> 2</option>
                            <option value="3"> 3</option>
                            <option value="4"> 4</option>
                        </select>
                        @error('cantidad_hojas') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- cantidad de ventanas -->
                    <div class="mb-3">
                        <label class="form-label">Cantidad de Ventanas</label>
                        <input type="number" class="form-control" wire:model="cantidad_ventanas">
                        @error('cantidad_ventanas') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- linea 20 o 25 -->
                    <div class="mb-3">
                        <label class="form-label">Linea</label>
                        <select class="form-select" wire:model="option_linea">
                            @foreach ($lineas as $linea)
                            <option value="{{ $linea->id_linea }}">Linea {{ $linea->linea }}</option>
                            @endforeach
                        </select>
                        @error('option_linea') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- color de vidrios -->
                    <div class="mb-3">
                        <label class="form-label">Color de vidrios</label>
                        <select class="form-select" wire:model="option_revestimiento">
                            @foreach($revestimientos as $revestimiento)
                            <option value="{{ $revestimiento->id_revestimiento }}">
                                {{ $revestimiento->revestimiento }} - {{ $revestimiento->precio_unitario }} Bs
                            </option>
                            @endforeach
                        </select>
                        @error('option_revestimiento') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <!-- boton para enviar -->
                    <button type="submit" class="btn btn-primary mb-3">
                        <i class="ti ti-plus"></i>
                        Añadir
                    </button>
                </form>
            </div>
            <!-- end formulario -->

            <!-- tabla para mostrar los datos ya calculados(precotizacion para el cliente) -->
            <div class="col-xl-8 table-responsive">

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

                                        <!-- buscador -->
                                        <div class="input-group input-group-flat w-auto">
                                            <span class="input-group-text">
                                                <!-- Download SVG icon from http://tabler.io/icons/icon/search -->
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                    <path d="M21 21l-6 -6"></path>
                                                </svg>
                                            </span>
                                            <input id="advanced-table-search" type="text" class="form-control" autocomplete="off">
                                            <span class="input-group-text">
                                                <kbd>ctrl + K</kbd>
                                            </span>
                                        </div>
                                        <!-- end buscador -->

                                        <!-- boton de añadir -->
                                        <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                            data-bs-target="#modal-report">
                                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Realizar Nueva Cotización
                                        </a>
                                        <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                            data-bs-target="#modal-report" aria-label="Create new report">
                                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                        </a>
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
                                            <th rowspan="2">Detalle</th>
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
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option value="1">Editar</option>
                                                    <option value="2">Eliminar</option>
                                                    <option value="3">Ver Computos Metricos</option>
                                                    <option value="4">ver P</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <!-- fin de los resultados -->

                                        <!-- los totales aca -->
                                        <tr>
                                        <tr>
                                            <td colspan="5" style="text-align: end;">Costo total en Bolivianos</td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" style="text-align: end;">Costo total en Dolares</td>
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
                                <a href="#" class="btn btn-primary d-none d-sm-inline-block m-2">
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

            </div>
            <!-- end tabla -->
        </div>

    </div>
    <!-- end card body -->

</div>