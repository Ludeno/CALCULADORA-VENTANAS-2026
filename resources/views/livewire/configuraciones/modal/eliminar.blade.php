
<div
    wire:ignore.self
    class="modal fade"
    id="modalEliminar"
    tabindex="-1"
    aria-labelledby="tituloEliminarRevestimiento"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <!-- ENCABEZADO -->
            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="tituloEliminarRevestimiento"
                >
                    <i class="ti ti-alert-triangle me-2 text-danger"></i>
                    Confirmar eliminación
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>

            <!-- CUERPO DEL MODAL -->
            <div class="modal-body text-center py-4">

                <!-- ICONO DE ADVERTENCIA -->
                <div class="mb-3">
                    <span class="avatar avatar-xl bg-red-lt text-danger">
                        <i
                            class="ti ti-trash"
                            style="font-size: 30px;"
                        ></i>
                    </span>
                </div>

                <!-- MENSAJE PRINCIPAL -->
                <h3 class="mb-2">
                    ¿Desea eliminar este revestimiento?
                </h3>

                <p class="text-secondary mb-0">
                    Está a punto de eliminar el revestimiento
                    seleccionado.
                </p>

                <p class="text-secondary small mt-2 mb-0">
                    Confirme la operación únicamente si está seguro
                    de que desea continuar.
                </p>

            </div>

            <!-- PIE DEL MODAL -->
            <div class="modal-footer">

                <!-- CANCELAR -->
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    <i class="ti ti-x me-1"></i>
                    Cancelar
                </button>

                <!-- CONFIRMAR ELIMINACIÓN -->
                <button
                    type="button"
                    class="btn btn-danger"
                    wire:click="eliminarRevestimiento"
                    wire:loading.attr="disabled"
                    wire:target="eliminarRevestimiento"
                >
                    <span
                        wire:loading.remove
                        wire:target="eliminarRevestimiento"
                    >
                        <i class="ti ti-trash me-1"></i>
                        Sí, eliminar
                    </span>

                    <span
                        wire:loading
                        wire:target="eliminarRevestimiento"
                    >
                        Eliminando...
                    </span>
                </button>

            </div>

        </div>

    </div>

    <!-- CERRAR MODAL MEDIANTE EVENTO LIVEWIRE -->
    @script
    <script>
        $wire.on('cerrar-modal', () => {

            const modalElement = document.getElementById(
                'modalEliminar'
            );

            if (modalElement) {

                const modal = bootstrap.Modal.getInstance(
                    modalElement
                );

                if (modal) {
                    modal.hide();
                }

            }

        });
    </script>
    @endscript

</div>
