<div>

    <!-- configuracion de perfileria -->
    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Perfileria</h3>
                        <p class="text-secondary m-0">Materia Prima</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton de añadir -->
                            <!-- <a href="#" class="btn btn-success d-none d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <i class="ti ti-plus"></i>
                                Nueva Perfileria
                            </a>
                            <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">
                            </a> -->
                            <!-- end de boton de añadir -->

                            <!-- boton para editar(actualizar) -->
                            <button class="btn btn-primary mt-2" wire:click="actualizarPerfileria">
                                Actualizar
                            </button>

                        </div>
                        @if($mensaje)
                        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                            <i class="ti ti-check"></i>
                            {{ $mensaje }}
                        </div>
                        @endif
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

                            @foreach ($estructuras as $index => $estructura)
                            <tr>
                                <td>{{ $estructura['id_precio_estructura'] }}</td>
                                <td>{{ $estructura['estructura'] }}</td>
                                <td>BARRA / 6mts.</td>
                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"> Bs </span>
                                        <input type="text" class="form-control" wire:model="estructuras.{{ $index }}.precio_unitario">
                                    </div>
                                </td>
                                <td>
                                    <!-- boton para eliminar -->
                                    <!-- <a href="#"
                                        class="btn btn-danger mt-2">
                                        Eliminar
                                    </a> -->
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
    <!-- end de perfileria -->

</div>