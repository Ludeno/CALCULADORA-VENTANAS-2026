<div>

    @include('livewire.configuracion.personalizacion.partials.cabecera', [
        'icono' => 'building',
        'color' => 'blue',
        'titulo' => 'Datos de la empresa',
        'subtitulo' => 'Información general que aparecerá en el sistema y en los documentos.',
        'migas' => [
            ['Inicio', url('/')],
            ['Personalización', route('personalizacion.sistema')],
            ['Datos de empresa', null],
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
                        <h3 class="fw-bold fs-2 mb-4">Información básica</h3>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">Nombre comercial *</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nombre_empresa') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="nombre_empresa">
                            @error('nombre_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">Razón social</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('razon_social') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="razon_social">
                            @error('razon_social') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">NIT</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nit') is-invalid @enderror"
                                   wire:model.live.debounce.300ms="nit">
                            @error('nit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-4">Tipo de empresa</label>
                            <select class="form-select form-select-lg @error('tipo_empresa') is-invalid @enderror"
                                    wire:model="tipo_empresa">
                                <option value="">Seleccionar...</option>
                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo }}">{{ $tipo }}</option>
                                @endforeach
                            </select>
                            @error('tipo_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="form-label fw-semibold fs-4">Descripción</label>
                            <textarea rows="4"
                                      class="form-control form-control-lg @error('descripcion') is-invalid @enderror"
                                      wire:model="descripcion"></textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                            'nombre' => $nombre_empresa,
                            'razon' => $razon_social,
                            'nit' => $nit,
                            'ciudad' => $config->ciudad,
                            'celular' => $config->celular,
                            'correo' => $config->correo,
                            'direccion' => $config->direccion,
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