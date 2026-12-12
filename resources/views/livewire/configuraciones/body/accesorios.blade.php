
<div>
    <!-- MÓDULO DE PRECIOS: ACCESORIOS -->
    <div class="card">

        <!-- ENCABEZADO -->
        <div class="card-header">
            <div class="row align-items-center g-3 w-100">

                <div class="col-12 col-md">
                    <h3 class="card-title mb-1">
                        <i class="ti ti-tool me-2"></i>
                        Accesorios
                    </h3>

                    <div class="text-secondary small">
                        Administración de precios de accesorios
                    </div>
                </div>

                <div class="col-12 col-md-auto">
                    <button
                        type="button"
                        class="btn btn-primary w-100"
                        wire:click="actualizarAccesorios"
                        wire:loading.attr="disabled"
                        wire:target="actualizarAccesorios"
                    >
                        <span
                            wire:loading.remove
                            wire:target="actualizarAccesorios"
                        >
                            <i class="ti ti-device-floppy me-1"></i>
                            Actualizar precios
                        </span>

                        <span
                            wire:loading
                            wire:target="actualizarAccesorios"
                        >
                            Guardando...
                        </span>
                    </button>
                </div>

            </div>
        </div>

        <!-- MENSAJE DE CONFIRMACIÓN -->
        @if($mensaje)
            <div class="card-body pb-0">
                <div class="alert alert-success mb-0" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-circle-check me-2"></i>
                        <div>{{ $mensaje }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TABLA DE ACCESORIOS -->
        <div class="table-responsive">
            <table class="table table-vcenter card-table">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">
                            N°
                        </th>

                        <th>
                            Accesorio
                        </th>

                        <th>
                            Unidad / Medida
                        </th>

                        <th style="min-width: 180px;">
                            Precio unitario
                        </th>

                        <th class="text-center">
                            Estado
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($accesorios ?? []) as $index => $accesorio)
                        <tr wire:key="accesorio-{{ $accesorio['id_precio_accesorio'] }}">

                            <!-- IDENTIFICADOR -->
                            <td class="text-center text-secondary">
                                {{ $accesorio['id_precio_accesorio'] }}
                            </td>

                            <!-- NOMBRE DEL ACCESORIO -->
                            <td>
                                <div class="fw-semibold">
                                    {{ $accesorio['accesorio'] }}
                                </div>
                            </td>

                            <!-- UNIDAD DE MEDIDA -->
                            <td>
                                <span class="text-secondary">
                                    —
                                </span>
                            </td>

                            <!-- PRECIO EDITABLE -->
                            <td>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        Bs
                                    </span>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        inputmode="decimal"
                                        class="form-control"
                                        wire:model="accesorios.{{ $index }}.precio_unitario"
                                        aria-label="Precio unitario de {{ $accesorio['accesorio'] }}"
                                    >
                                </div>
                            </td>

                            <!-- ESTADO -->
                            <td class="text-center">
                                <span class="badge bg-green-lt">
                                    Editable
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-secondary">
                                    <i
                                        class="ti ti-database-off"
                                        style="font-size: 32px;"
                                    ></i>

                                    <p class="mt-2 mb-0">
                                        No hay accesorios disponibles.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- PIE DE TABLA -->
        <div class="card-footer">
            <div class="row align-items-center g-2">

                <div class="col-12 col-md">
                    <span class="text-secondary small">
                        Total de accesorios:
                        <strong>{{ count($accesorios) }}</strong>
                    </span>
                </div>

                <div class="col-12 col-md-auto">
                    <span class="text-secondary small">
                        Modifique los precios y presione
                        «Actualizar precios» para guardar.
                    </span>
                </div>

            </div>
        </div>

    </div>
</div>
