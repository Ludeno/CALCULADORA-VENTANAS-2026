
<div
    wire:ignore.self
    class="modal fade"
    id="modalCrearRevestimiento"
    tabindex="-1"
    aria-labelledby="tituloCrearRevestimiento"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <!-- ENCABEZADO -->
            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="tituloCrearRevestimiento"
                >
                    <i class="ti ti-plus me-2 text-primary"></i>
                    Nuevo Revestimiento
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>

            <!-- CUERPO DEL MODAL -->
            <div class="modal-body">

                <p class="text-secondary mb-4">
                    Complete los siguientes campos para registrar
                    un nuevo revestimiento.
                </p>

                <!-- NOMBRE DEL REVESTIMIENTO -->
                <div class="mb-3">

                    <label
                        for="crearTipoVidrio"
                        class="form-label required"
                    >
                        Nombre del revestimiento
                    </label>

                    <input
                        type="text"
                        id="crearTipoVidrio"
                        class="form-control @error('tipo_vidrio') is-invalid @enderror"
                        wire:model="tipo_vidrio"
                        placeholder="Ingrese el nombre del revestimiento"
                    >

                    @error('tipo_vidrio')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- PRECIO -->
                <div class="mb-3">

                    <label
                        for="crearPrecioRevestimiento"
                        class="form-label required"
                    >
                        Precio
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Bs
                        </span>

                        <input
                            type="number"
                            id="crearPrecioRevestimiento"
                            class="form-control @error('precio') is-invalid @enderror"
                            wire:model="precio"
                            step="0.01"
                            inputmode="decimal"
                            placeholder="0.00"
                        >

                        @error('precio')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <!-- DIVISIÓN DEL PRECIO -->
                <div class="mb-3">

                    <label
                        for="crearDivisionPrecio"
                        class="form-label"
                    >
                        Dividir el precio
                    </label>

                    <input
                        type="number"
                        id="crearDivisionPrecio"
                        class="form-control @error('dividir') is-invalid @enderror"
                        wire:model="dividir"
                        step="0.01"
                        inputmode="decimal"
                    >

                    <div class="form-hint mt-2">
                        Modifique este valor únicamente si necesita
                        dividir el precio. De lo contrario, conserve
                        el valor predeterminado.
                    </div>

                    @error('dividir')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <!-- PIE DEL MODAL -->
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    Cancelar
                </button>

                <button
                    type="button"
                    class="btn btn-primary"
                    wire:click="crearRevestimiento"
                    wire:loading.attr="disabled"
                    wire:target="crearRevestimiento"
                >
                    <span
                        wire:loading.remove
                        wire:target="crearRevestimiento"
                    >
                        <i class="ti ti-device-floppy me-1"></i>
                        Guardar revestimiento
                    </span>

                    <span
                        wire:loading
                        wire:target="crearRevestimiento"
                    >
                        Guardando...
                    </span>
                </button>

            </div>

        </div>

    </div>

    <!-- CERRAR MODAL DESPUÉS DE GUARDAR -->
    @script
    <script>
        $wire.on('cerrar-modal', () => {
            const modalElement = document.getElementById(
                'modalCrearRevestimiento'
            );

            if (modalElement) {
                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    modal.hide();
                }
            }
        });
    </script>
    @endscript

</div>
