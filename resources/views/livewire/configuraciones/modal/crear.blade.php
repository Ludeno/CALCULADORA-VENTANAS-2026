<div
    wire:ignore.self
    class="modal fade"
    id="modalCrearRevestimiento"
    tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Crear un nuevo Revestimiento
                </h5>

            </div>

            <div class="modal-body">

                <!-- formulario para crear un nuevo revestimeinto -->
                <div class="mb-3">
                    <label for="" class="form-label">Revestimiento</label>
                    <input type="text" class="form-control" wire:model="tipo_vidrio" />
                    @error('tipo_vidrio') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Precio</label>
                    <input type="number" class="form-control" wire:model="precio" step="0.01" />
                    @error('precio') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Dividir el precio</label>
                    <input type="number" class="form-control" wire:model="dividir" step="0.01"/>
                    <small class="form-text text-body-secondary">Solo si se va a dividir el precio modifique esta parte, si no, entonces dejar por defecto</small>
                    <br>
                    @error('dividir') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!-- end formulario -->

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Cancelar

                </button>

                <button
                    class="btn btn-danger"
                    wire:click="crearRevestimiento">

                    Enviar

                </button>

            </div>

        </div>

    </div>

    <!-- script - cerrar modal - eliminar -->
    @script
    <script>
        $wire.on('cerrar-modal', () => {

            bootstrap.Modal
                .getInstance(document.getElementById('modalCrearRevestimiento'))
                .hide();

        });
    </script>
    @endscript

</div>