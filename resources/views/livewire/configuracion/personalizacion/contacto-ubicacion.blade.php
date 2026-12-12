<div>

    @include('livewire.configuracion.personalizacion.partials.cabecera', [
        'icono' => 'phone',
        'color' => 'green',
        'titulo' => 'Contacto y ubicación',
        'subtitulo' => 'Correo, teléfonos y dirección que aparecerán en el sistema y en los documentos.',
        'migas' => [
            ['Inicio', url('/')],
            ['Personalización', route('personalizacion.sistema')],
            ['Contacto y ubicación', null],
        ],
    ])

    @if (session()->has('success'))
        <div class="alert alert-success fs-4">{{ session('success') }}</div>
    @endif

    <form wire:submit="guardar">
        <div class="row g-4">

            <div class="col-12 col-xl-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-4">Información de contacto</h3>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">Correo</label>
                            <input type="email"
                                   class="form-control form-control-lg @error('correo') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="correo">
                            @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-4">Celular</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('celular') is-invalid @enderror"
                                       wire:model.live.debounce.300ms="celular">
                                @error('celular') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-4">Teléfono</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('telefono') is-invalid @enderror"
                                       wire:model="telefono">
                                @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">Dirección</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('direccion') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="direccion">
                            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="form-label fw-semibold fs-4">Ciudad</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('ciudad') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="ciudad">
                            @error('ciudad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-4">Vista previa</h3>

                        @include('livewire.configuracion.personalizacion.partials.vista-empresa', [
                            'logo' => $config->logo_url,
                            'nombre' => $config->nombre_empresa,
                            'razon' => $config->razon_social,
                            'nit' => $config->nit,
                            'ciudad' => $ciudad,
                            'celular' => $celular,
                            'correo' => $correo,
                            'direccion' => $direccion,
                        ])
                    </div>
                </div>
            </div>

        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5"
                    wire:loading.attr="disabled" wire:target="guardar">
                <i class="ti ti-device-floppy me-2"></i> Guardar cambios
            </button>
        </div>
    </form>
</div>