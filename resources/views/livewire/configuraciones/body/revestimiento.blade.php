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
                            <a href="#" class="btn btn-success d-sm-inline-block" data-bs-toggle="modal"
                                data-bs-target="#modal-report">
                                <i class="ti ti-plus"></i>
                                Nuevo Revestimiento
                            </a>
                            <!-- report  -->
                            <a href="#" class="btn btn-primary d-none d-sm-none btn-icon" data-bs-toggle="modal"
                                data-bs-target="#modal-report" aria-label="Create new report">
                            </a>
                            <!-- end report  -->

                            <!-- end de boton de añadir -->

                            <!-- boton para editar(actualizar) -->
                            <button class="btn btn-primary mt-2" wire:click="actualizarRevestimiento">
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

                            @foreach ($revestimientos as $index => $revestimiento)
                            <tr>
                                <td>{{ $revestimiento['id_precio_vidrio'] }}</td>

                                <td>{{ $revestimiento['tipo_vidrio'] }}</td>

                                <td>LAMINA 4 mm</td>

                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"> Bs </span>
                                        <input type="text" class="form-control" wire:model="revestimientos.{{ $index }}.precio">
                                    </div>
                                </td>

                                <td>
                                    <!-- boton para eliminar -->
                                    <button
                                        wire:click="confirmarEliminar({{ $revestimiento['id_precio_vidrio'] }})"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminar"
                                        class="btn btn-danger mt-2">
                                        Eliminar
                                    </button>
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

    <!-- para abrie l modal de eliminar -->
    @include('livewire.configuraciones.modal.eliminar')

</div>