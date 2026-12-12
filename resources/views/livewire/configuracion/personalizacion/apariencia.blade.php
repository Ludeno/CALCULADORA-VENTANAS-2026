<div>

    @include('livewire.configuracion.personalizacion.partials.cabecera', [
        'icono' => 'palette',
        'color' => 'orange',
        'titulo' => 'Apariencia del sistema',
        'subtitulo' => 'Elige el color del menú lateral. El sistema genera la escala de tonos automáticamente.',
        'migas' => [
            ['Inicio', url('/')],
            ['Personalización', route('personalizacion.sistema')],
            ['Apariencia', null],
        ],
    ])

    @if (session()->has('success'))
        <div class="alert alert-success fs-4">{{ session('success') }}</div>
    @endif

    <form wire:submit="guardar">
        <div class="row g-4">

            {{-- Color --}}
            <div class="col-12 col-xl-5">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-2">Color del menú</h3>
                        <div class="text-secondary fs-5 mb-4">
                            Los 8 botones del menú usan tonos de este color, del más oscuro al más claro.
                        </div>

                        <label class="form-label fw-semibold fs-4">Color principal</label>
                        <div class="input-group input-group-lg">
                            <input type="color"
                                   class="form-control form-control-color"
                                   style="max-width: 90px;"
                                   wire:model.live="color_principal">
                            <input type="text"
                                   class="form-control @error('color_principal') is-invalid @enderror"
                                   maxlength="7"
                                   wire:model.blur="color_principal">
                        </div>
                        @error('color_principal')
                            <div class="text-danger fs-5 mt-2">{{ $message }}</div>
                        @enderror

                        <div class="d-flex rounded overflow-hidden mt-4" style="height: 34px;">
                            @foreach ($escala as $tono)
                                <div class="flex-fill" style="background: {{ $tono['fondo'] }};"></div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-lg w-100 mt-4" wire:click="restablecer">
                            <i class="ti ti-refresh me-2"></i> Restablecer color original
                        </button>
                    </div>
                </div>
            </div>

            {{-- Vista previa --}}
            <div class="col-12 col-xl-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-2 mb-4">Vista previa del menú</h3>

                        @php
                            $items = [
                                ['home', 'Inicio'],
                                ['calculator', 'Cotizaciones'],
                                ['report-analytics', 'Informes'],
                                ['currency-dollar', 'Precios'],
                                ['clipboard-list', 'Solicitud'],
                                ['printer', 'Imprimir'],
                                ['settings', 'Personalización del sistema'],
                                ['logout', 'Salir'],
                            ];
                        @endphp

                        <div class="d-flex flex-column gap-3">
                            @foreach ($items as $i => $item)
                                <div class="rounded-3 d-flex align-items-center gap-3 px-3"
                                     style="min-height: 60px; font-size: 1.3rem; font-weight: 700;
                                            background: {{ $escala[$i]['fondo'] }};
                                            color: {{ $escala[$i]['texto'] }};">
                                    <i class="ti ti-{{ $item[0] }}" style="font-size: 1.7rem;"></i>
                                    {{ $item[1] }}
                                </div>
                            @endforeach
                        </div>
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