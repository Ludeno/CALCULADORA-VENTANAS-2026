<div>

    <div class="modal modal-blur fade" id="modal-cliente" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Formulario Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <form wire:submit.prevent="cotizacion">
                        <div class="row">
                            <!-- ci -->
                            <div class="mb-3 col-xl-4">
                                <label class="form-label">CI</label>
                                <input type="text" class="form-control" wire:model="ci">
                                @error('ci') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- nombre -->
                            <div class="mb-3 col-xl-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" wire:model="nombre">
                                @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- apellido paterno -->
                            <div class="mb-3 col-xl-6">
                                <label class="form-label">Apellido paterno</label>
                                <input type="text" class="form-control" wire:model="apellido_paterno">
                                @error('apellido_paterno') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- apellido materno -->
                            <div class="mb-3 col-xl-6">
                                <label class="form-label">Apellido materno</label>
                                <input type="number" class="form-control" step="0" wire:model="apellido_materno">
                                @error('apellido_materno') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- celular -->
                            <div class="mb-3 col-xl-4">
                                <label class="form-label">Celular</label>
                                <input type="text" class="form-control" wire:model="celular">
                                @error('celular') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <!-- boton para enviar -->
                        <button type="submit" class="btn btn-primary mb-3">
                            <i class="ti ti-plus"></i>
                            Guardar
                        </button>
                    </form>

                </div>

                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Cancel
                    </a>
                    <a href="#" class="btn btn-primary ms-auto" data-bs-dismiss="modal">
                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        Create new report
                    </a>
                </div>

            </div>
        </div>
    </div>


</div>