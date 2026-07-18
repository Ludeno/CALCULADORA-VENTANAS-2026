<div>

    <!-- configuracion de accesorios -->
    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Accesorios</h3>
                        <p class="text-secondary m-0">Materia Prima</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton de añadir -->
                            <a href="#" class="btn btn-primary d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <i class="ti ti-plus"></i>
                                Nuevo Accesorio
                            </a>
                            <a href="#" class="btn btn-primary d-none d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">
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
                    <table class="table table-vcenter table-selectable">
                        <thead>
                            <tr>
                                <th>
                                    N°
                                </th>
                                <th>
                                    Perfileria
                                </th>
                                <th>
                                    Unidad/Medida
                                </th>
                                <th>
                                    Precio Unitario
                                </th>
                                <th>
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody">

                            @foreach ($accesorios as $accesorio)
                            <tr>
                                <td>{{ $accesorio['id_precio_accesorio'] }}</td>
                                <td>{{ $accesorio['accesorio'] }}</td>
                                <td></td>
                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"> Bs </span>
                                        <input type="text" class="form-control" value="{{ $accesorio['precio_unitario'] }}">
                                    </div>
                                </td>
                                <td>
                                    <!-- boton para editar(actualizar) -->
                                    <a href="#"
                                        class="btn btn-primary mt-2">
                                        Actualizar
                                    </a>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                <!-- end body card -->

            </div>
        </div>
    </div>
    <!-- end configuracion de accesorios -->

</div>