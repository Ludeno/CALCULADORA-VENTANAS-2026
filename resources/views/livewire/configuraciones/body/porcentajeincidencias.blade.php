<div>

    <!-- configuracion de mano de obra -->
    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Porcentaje de Incedencia</h3>
                        <p class="text-secondary m-0">Porcentajes</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton para editar(actualizar) -->
                            <button class="btn btn-primary mt-2" wire:click="actualizarPorcentajeIncidencias">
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
                                    Incidencia
                                </th>
                                <th>
                                    Porcentaje
                                </th>
                                <th>
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody">

                            @foreach ($porcentaje_incidencias as $index => $incidencia)
                            <tr>
                                <td>{{ $incidencia['id_porcentaje_incidencia'] }}</td>

                                <td>{{ $incidencia['incidencia'] }}</td>

                                <td>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" wire:model="porcentaje_incidencias.{{ $index }}.porcentaje">
                                        <span class="input-group-text"> % </span>
                                    </div>
                                </td>

                                <td>
                                    <!-- boton para eliminar -->
                                    <!-- <button
                                        wire:click="confirmarEliminar({{ $incidencia['id_porcentaje_incidencia'] }})"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminar"
                                        class="btn btn-danger mt-2">
                                        Eliminar
                                    </button> -->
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
    <!-- end de configuracion de mano de obra -->

</div>