<div>

    <!-- configuracion de mano de obra -->
    <div class="card">
        <div class="card-table">
            <div class="card-header">
                <div class="row w-full">
                    <div class="col">
                        <h3 class="card-title mb-0">Mano de Obra</h3>
                        <p class="text-secondary m-0">Costos</p>
                    </div>

                    <!-- nav card -->
                    <div class="col-md-auto col-sm-12">
                        <div class="ms-auto d-flex flex-wrap btn-list">

                            <!-- boton para editar(actualizar) -->
                            <button class="btn btn-primary mt-2" wire:click="actualizarManoObra">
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
                                    Mano de obra
                                </th>
                                <th>
                                    Costo
                                </th>
                                <th>
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody">

                            @foreach ($mano_obras as $index => $mano_obra)
                            <tr>
                                <td>{{ $mano_obra['id_precio_mano_obra'] }}</td>

                                <td>{{ $mano_obra['mano_obra'] }}</td>

                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"> Bs </span>
                                        <input type="text" class="form-control" wire:model="mano_obras.{{ $index }}.costo">
                                    </div>
                                </td>

                                <td>
                                    <!-- boton para eliminar -->
                                    <!-- <button
                                        wire:click="confirmarEliminar({{ $mano_obra['id_precio_mano_obra'] }})"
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