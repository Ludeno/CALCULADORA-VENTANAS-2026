<div x-data="{ vistaLogo: null, vistaFavicon: null }"
     x-on:logo-quitado.window="vistaLogo = null"
     x-on:favicon-quitado.window="vistaFavicon = null">

    @include('livewire.configuracion.personalizacion.partials.cabecera', [
        'icono' => 'photo',
        'color' => 'pink',
        'titulo' => 'Logo e identidad visual',
        'subtitulo' => 'Configura el logo, favicon y nombre que se mostrará en el sistema.',
        'migas' => [
            ['Inicio', url('/')],
            ['Personalización', route('personalizacion.sistema')],
            ['Logo e identidad', null],
        ],
    ])

    @if (session()->has('success'))
        <div class="alert alert-success fs-4">{{ session('success') }}</div>
    @endif

    <form wire:submit="guardar">
        <div class="row g-4">

            {{-- Logotipo principal --}}
            <div class="col-12 col-xl-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-4">Logotipo principal</h3>

                        <div class="row g-4 align-items-center">
                            <div class="col-12 col-md-6">
                                <div class="border border-2 rounded d-flex align-items-center justify-content-center"
                                     style="height: 260px; border-style: dashed !important;">

                                    {{-- Vista previa inmediata del archivo elegido --}}
                                    <template x-if="vistaLogo">
                                        <img :src="vistaLogo" alt="Logo nuevo"
                                             style="max-width: 90%; max-height: 90%;">
                                    </template>

                                    {{-- Logo guardado o, si no hay, texto --}}
                                    <div x-show="!vistaLogo" class="d-flex align-items-center justify-content-center w-100 h-100">
                                        @if ($logo && $logo->isPreviewable())
                                            <img src="{{ $logo->temporaryUrl() }}" alt="Logo"
                                                 style="max-width: 90%; max-height: 90%;">
                                        @elseif ($config->logo_url)
                                            <img src="{{ $config->logo_url }}" alt="Logo"
                                                 style="max-width: 90%; max-height: 90%;">
                                        @else
                                            <span class="text-secondary fs-4">Sin logo</span>
                                        @endif
                                    </div>
                                </div>

                                <div x-show="vistaLogo" x-cloak class="text-green fs-5 mt-3">
                                    <i class="ti ti-circle-check me-1"></i>
                                    Este es el logo que elegiste. Presiona "Guardar cambios" para aplicarlo.
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="ti ti-upload me-2"></i> Seleccionar archivo
                                    <input type="file" wire:model="logo" accept=".png,.jpg,.jpeg,.webp" hidden
                                           x-on:change="vistaLogo = ($event.target.files[0] && $event.target.files[0].type.startsWith('image/')) ? URL.createObjectURL($event.target.files[0]) : null">
                                </label>

                                <button type="button" class="btn btn-lg w-100 mb-3"
                                        wire:click="quitarLogo"
                                        wire:confirm="¿Quitar el logo actual?">
                                    Quitar logo
                                </button>

                                <div class="text-secondary fs-5">
                                    PNG, JPG o WebP. Máximo 2 MB. Recomendado: 500x500 px.
                                </div>
                                <div wire:loading wire:target="logo" class="text-secondary fs-5">Cargando imagen...</div>
                                @error('logo') <div class="text-danger fs-5 mt-2">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Favicon --}}
            <div class="col-12 col-xl-5">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-4">Favicon (icono de pestaña)</h3>

                        <div class="row g-4 align-items-center">
                            <div class="col-12 col-md-5">
                                <div class="border border-2 rounded d-flex align-items-center justify-content-center"
                                     style="height: 160px; border-style: dashed !important;">

                                    <template x-if="vistaFavicon">
                                        <img :src="vistaFavicon" alt="Favicon nuevo"
                                             style="max-width: 70%; max-height: 70%;">
                                    </template>

                                    <div x-show="!vistaFavicon" class="d-flex align-items-center justify-content-center w-100 h-100">
                                        @if ($favicon && $favicon->isPreviewable())
                                            <img src="{{ $favicon->temporaryUrl() }}" alt="Favicon"
                                                 style="max-width: 70%; max-height: 70%;">
                                        @elseif ($favicon)
                                            <i class="ti ti-file-check fs-1 text-green"></i>
                                        @elseif ($config->favicon_url)
                                            <img src="{{ $config->favicon_url }}" alt="Favicon"
                                                 style="max-width: 70%; max-height: 70%;">
                                        @else
                                            <span class="text-secondary fs-4">Sin favicon</span>
                                        @endif
                                    </div>
                                </div>

                                <div x-show="vistaFavicon" x-cloak class="text-green fs-5 mt-3">
                                    <i class="ti ti-circle-check me-1"></i> Favicon elegido.
                                </div>
                            </div>

                            <div class="col-12 col-md-7">
                                <label class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="ti ti-upload me-2"></i> Seleccionar archivo
                                    <input type="file" wire:model="favicon" accept=".png,.ico" hidden
                                           x-on:change="vistaFavicon = ($event.target.files[0] && $event.target.files[0].type.startsWith('image/')) ? URL.createObjectURL($event.target.files[0]) : null">
                                </label>

                                <button type="button" class="btn btn-lg w-100 mb-3"
                                        wire:click="quitarFavicon"
                                        wire:confirm="¿Quitar el favicon actual?">
                                    Quitar favicon
                                </button>

                                <div class="text-secondary fs-5">
                                    PNG o ICO. Máximo 1 MB. Recomendado: 32x32 px.
                                </div>
                                <div wire:loading wire:target="favicon" class="text-secondary fs-5">Cargando imagen...</div>
                                @error('favicon') <div class="text-danger fs-5 mt-2">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Nombre y eslogan --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-4">Nombre del sistema *</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('nombre_sistema') is-invalid @enderror"
                                       wire:model="nombre_sistema">
                                @error('nombre_sistema') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-4">Eslogan (opcional)</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('eslogan') is-invalid @enderror"
                                       wire:model="eslogan">
                                @error('eslogan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5"
                    wire:loading.attr="disabled" wire:target="guardar,logo,favicon">
                <i class="ti ti-device-floppy me-2"></i> Guardar cambios
            </button>
        </div>
    </form>
</div>