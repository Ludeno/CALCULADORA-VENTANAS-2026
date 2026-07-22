<div
    wire:ignore.self
    class="modal fade"
    id="modalEliminar"
    tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Confirmar eliminación
                </h5>

            </div>

            <div class="modal-body">

                ¿Desea eliminar este revestimiento?

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Cancelar

                </button>

                <button
                    class="btn btn-danger"
                    wire:click="eliminarRevestimiento">

                    Eliminar

                </button>

            </div>

        </div>

    </div>

    <!-- script - cerrar modal - eliminar -->
    @script
    <script>
        $wire.on('cerrar-modal', () => {

            bootstrap.Modal
                .getInstance(document.getElementById('modalEliminar'))
                .hide();

        });
    </script>
    @endscript

</div>