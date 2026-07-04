<div>

    <!-- configuracion de vidrios (revestimiento) -->
    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Revestimiento</h3>
                        <p class="text-secondary m-0">Materia Prima</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton de añadir -->
                            <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <i class="ti ti-plus"></i>
                                Nuevo Revestimiento
                            </a>
                            <!-- report  -->
                            <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">
                            </a>
                            <!-- end report  -->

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
                                <!-- opciones de acciones -->
                                <th>
                                    Acciones
                                </th>

                            </tr>
                        </thead>
                        <tbody class="table-tbody">

                            @foreach ($revestimientos as $revestimiento)
                            <tr>
                                <td></td>

                                <td>{{ $revestimiento['tipo_vidrio'] }}</td>

                                <td></td>

                                <td>{{ $revestimiento['precio'] }} Bs</td>

                                <td>
                                    <select class="form-select" aria-label="Default select example">
                                        <option value="1">Editar</option>
                                        <option value="2">Eliminar</option>
                                    </select>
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
    <!-- end de configuracion de vidrios (revestimiento) -->

</div>