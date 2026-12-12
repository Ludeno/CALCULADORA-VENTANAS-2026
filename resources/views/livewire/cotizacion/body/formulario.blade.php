<div>
    <style>
        .cot-por-guardar { font-weight:800; color:#102f65; margin:4px 0 10px; font-size:16px; }
        .tabla-medidas {
            min-width: 960px;
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 16px;
            color: #102f65;
        }

        .tabla-medidas th,
        .tabla-medidas td {
            border: 1px solid #8ac9ed;
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        .tabla-medidas thead tr:nth-child(1) th {
            background-color: #17418b;
            color: #fff;
            font-weight: bold;
        }

        .tabla-medidas thead tr:nth-child(2) th {
            background-color: #2563bd;
            color: #fff;
            font-weight: bold;
        }

        .tabla-medidas tbody tr:hover td {
            background-color: #eaf3fc;
        }

        .contenedor-medidas {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            max-width: 100%;
            margin-bottom: 15px;
        }

        .tabla-medidas .fila-vacia td {
            padding: 22px;
            color: #17418b;
            background-color: #eaf3fc;
        }

        .tabla-medidas .acciones-fila {
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        .tabla-medidas .btn-accion {
            min-height: 40px;
            font-weight: 700;
        }

        .mensaje-revestimiento {
            padding: 10px;
            border: 1px solid #dc3545;
            background-color: #fff3f3;
            color: #a00000;
            border-radius: 4px;
        }

        .botones-preliminar .btn {
            min-height: 48px;
            font-size: 17px;
            font-weight: 700;
        }

        .botones-preliminar .btn-primary {
            background-color: #1e52a5;
            border-color: #1e52a5;
            color: #fff;
        }

        .botones-preliminar .btn-primary:hover,
        .botones-preliminar .btn-primary:focus {
            background-color: #17418b;
            border-color: #17418b;
        }

        .botones-preliminar .btn-success {
            background-color: #102f65;
            border-color: #102f65;
            color: #fff;
        }

        .botones-preliminar .btn-success:hover,
        .botones-preliminar .btn-success:focus {
            background-color: #091d3e;
            border-color: #091d3e;
        }

        /* ===== Modal de cotización preliminar =====
           Escala de azules (de fuerte a suave):
           --m1 #102F65  --m2 #17418B  --m3 #1E52A5  --m4 #2563BD
           --m5 #468ED4  --m6 #8AC9ED  --m7 #D4E6F7  --m8 #EAF3FC  --m9 #F6FAFE */
        #modal-cotizacion-preliminar {
            --m1: #102f65;
            --m2: #17418b;
            --m3: #1e52a5;
            --m4: #2563bd;
            --m5: #468ed4;
            --m6: #8ac9ed;
            --m7: #d4e6f7;
            --m8: #eaf3fc;
            --m9: #f6fafe;
        }

        #modal-cotizacion-preliminar .modal-content {
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 18px 48px rgba(16, 47, 101, .35);
        }

        #modal-cotizacion-preliminar .modal-header {
            background: linear-gradient(90deg, var(--m1), var(--m3));
            border-bottom: 0;
            padding: 16px 22px;
        }

        #modal-cotizacion-preliminar .modal-title {
            font-weight: 700;
            color: #fff;
        }

        #modal-cotizacion-preliminar .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: .9;
        }

        #modal-cotizacion-preliminar .modal-body {
            background-color: var(--m9);
        }

        #modal-cotizacion-preliminar .grupo-titulo {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--m3);
            border-bottom: 2px solid var(--m6);
            padding-bottom: 4px;
            margin-bottom: 4px;
        }

        #modal-cotizacion-preliminar .form-label {
            font-weight: 700;
            color: var(--m1);
        }

        #modal-cotizacion-preliminar .form-control,
        #modal-cotizacion-preliminar .form-select {
            min-height: 48px;
            font-size: 17px;
            color: var(--m1);
            background-color: #fff;
            border: 1px solid var(--m6);
            border-radius: 8px;
        }

        #modal-cotizacion-preliminar .form-control:focus,
        #modal-cotizacion-preliminar .form-select:focus {
            border-color: var(--m4);
            outline: 3px solid var(--m5);
            outline-offset: 1px;
        }

        #modal-cotizacion-preliminar .campo-dimension {
            background-color: var(--m8);
        }

        #modal-cotizacion-preliminar .campo-opcion {
            background-color: var(--m7);
        }

        #modal-cotizacion-preliminar .error {
            color: #b00020;
            font-size: 15px;
            display: block;
            margin-top: 5px;
        }

        #modal-cotizacion-preliminar .modal-footer {
            background-color: var(--m8);
            border-top: 1px solid var(--m6);
        }

        #modal-cotizacion-preliminar .btn {
            min-height: 48px;
            font-size: 17px;
            font-weight: 700;
        }

        #modal-cotizacion-preliminar .btn-primary {
            background-color: var(--m3);
            border-color: var(--m3);
            color: #fff;
        }

        #modal-cotizacion-preliminar .btn-primary:hover,
        #modal-cotizacion-preliminar .btn-primary:focus {
            background-color: var(--m2);
            border-color: var(--m2);
        }

        #modal-cotizacion-preliminar .btn-outline-secondary {
            color: var(--m2);
            border-color: var(--m5);
            background-color: transparent;
        }

        #modal-cotizacion-preliminar .btn-outline-secondary:hover,
        #modal-cotizacion-preliminar .btn-outline-secondary:focus {
            background-color: var(--m7);
            border-color: var(--m4);
            color: var(--m1);
        }
    </style>

    {{-- Botón oculto: lo usa el botón "Editar" del detalle de cotización para abrir el modal --}}
    <button type="button" id="abrir-modal-preliminar" class="d-none" tabindex="-1" aria-hidden="true"
            data-bs-toggle="modal" data-bs-target="#modal-cotizacion-preliminar"></button>

    <form id="form-cotizacion" wire:submit.prevent="cotizacion">

        {{-- TABLA DE COTIZACIÓN PRELIMINAR (solo aparece cuando hay ventanas por guardar) --}}
        @if(count($preliminar) > 0)
        <div class="cot-por-guardar">Ventanas por guardar en el detalle</div>
        <div class="contenedor-medidas" role="region" aria-label="Tabla de cotización preliminar" tabindex="0">
            <table class="tabla-medidas">
                <thead>
                    <tr>
                        <th colspan="2">DIMENSIONES</th>
                        <th>NRO. HOJAS</th>
                        <th>CANTIDAD</th>
                        <th>COLOR DE VIDRIOS</th>
                        <th>LÍNEA</th>
                        <th rowspan="2">ACCIONES</th>
                    </tr>

                    <tr>
                        <th>ALTO (m)</th>
                        <th>ANCHO (m)</th>
                        <th>HOJAS</th>
                        <th>VENTANAS</th>
                        <th>VIDRIOS</th>
                        <th>ALUMINIO</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($preliminar as $indice => $fila)
                        <tr wire:key="preliminar-{{ $indice }}">
                            <td class="celda-amarilla">{{ is_numeric($fila['alto'] ?? null) ? number_format((float) $fila['alto'], 2, '.', '') : '-' }}</td>
                            <td class="celda-amarilla">{{ is_numeric($fila['ancho'] ?? null) ? number_format((float) $fila['ancho'], 2, '.', '') : '-' }}</td>
                            <td>{{ $fila['hojas'] + 0 }}</td>
                            <td>{{ $fila['cantidad'] + 0 }}</td>
                            <td>{{ $fila['vidrio'] }}</td>
                            <td>Línea {{ $fila['linea'] + 0 }}</td>
                            <td>
                                <div class="acciones-fila">
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm btn-accion"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-cotizacion-preliminar"
                                        wire:click="editarPreliminar({{ $indice }})"
                                        aria-label="Editar ventana {{ $indice + 1 }}"
                                    >
                                        <i class="ti ti-edit"></i>
                                        Editar
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm btn-accion"
                                        wire:click="quitarPreliminar({{ $indice }})"
                                        aria-label="Quitar ventana {{ $indice + 1 }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="fila-vacia">
                            <td colspan="7">
                                Presione <strong>Añadir</strong> para ingresar los datos de una ventana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif

        {{-- Botón "Añadir Ventana": se dibuja en la barra superior, pero sigue siendo de este componente --}}
        @teleport('#cot-boton-anadir')
            <button
                type="button"
                class="cot-btn-anadir"
                data-bs-toggle="modal"
                data-bs-target="#modal-cotizacion-preliminar"
                wire:click="nuevaVentana"
            >
                <i class="ti ti-layout-board-split"></i>
                <span>+ Añadir Ventana</span>
            </button>
        @endteleport

        {{-- BOTONES --}}
        <div class="botones-preliminar d-flex flex-wrap gap-2 mb-3">
            @if(count($preliminar) > 0)
                <button
                    type="button"
                    class="btn btn-success"
                    wire:click="guardarEnDetalle"
                    wire:loading.attr="disabled"
                    wire:target="guardarEnDetalle"
                >
                    <i class="ti ti-device-floppy"></i>
                    Guardar en Detalle de Cotización
                </button>
            @endif
        </div>

        @if(!empty($error_revestimientos))
            <div class="mensaje-revestimiento mb-3">
                {{ $error_revestimientos }}
            </div>
        @endif

        @if(session()->has('exito'))
            <div class="alert alert-success">
                {{ session('exito') }}
            </div>
        @endif

        <div
            wire:loading
            wire:target="cotizacion"
            class="text-secondary mb-3"
        >
            Calculando cotización...
        </div>

        {{-- MODAL --}}
        <div
            class="modal fade"
            id="modal-cotizacion-preliminar"
            tabindex="-1"
            aria-labelledby="titulo-modal-cotizacion"
            aria-hidden="true"
            data-bs-backdrop="static"
            wire:ignore.self
        >
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="titulo-modal-cotizacion">
                            @if($indice_detalle !== null)
                                Editar ventana {{ $indice_detalle + 1 }} del detalle de cotización
                            @elseif($indice_edicion !== null)
                                Editar ventana {{ $indice_edicion + 1 }} de la cotización preliminar
                            @else
                                Añadir ventana a la cotización preliminar
                            @endif
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"
                            wire:click="cancelarEdicion"
                        ></button>
                    </div>

                    <div class="modal-body">

                        @if(session()->has('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if(empty($revestimientos ?? []))
                            <div class="mensaje-revestimiento mb-3">
                                {{ $error_revestimientos ?: 'No hay revestimientos de vidrio disponibles.' }}
                            </div>
                        @endif

                        <div class="row g-3">

                            {{-- LÍNEA DE ALUMINIO (arriba, al centro) --}}
                            <div class="col-12 col-md-4 offset-md-4">
                                <label for="option_linea" class="form-label">Línea de aluminio</label>
                                <select
                                    id="option_linea"
                                    class="form-select campo-opcion"
                                    wire:model="option_linea"
                                    aria-label="Línea de aluminio"
                                >
                                    <option value="">Seleccione</option>
                                    <option value="20">Línea 20</option>
                                    <option value="25">Línea 25</option>
                                </select>
                                @error('option_linea')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- DIMENSIONES --}}
                            <div class="col-12 mt-4">
                                <div class="grupo-titulo">Dimensiones</div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="alto" class="form-label">Alto (m)</label>
                                <input
                                    id="alto"
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    inputmode="decimal"
                                    class="form-control campo-dimension"
                                    wire:model="alto"
                                    aria-label="Alto en centímetros"
                                >
                                @error('alto')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="ancho" class="form-label">Ancho (m)</label>
                                <input
                                    id="ancho"
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    inputmode="decimal"
                                    class="form-control campo-dimension"
                                    wire:model="ancho"
                                    aria-label="Ancho en centímetros"
                                >
                                @error('ancho')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- CARACTERÍSTICAS: nro. de hojas | cantidad de ventanas | color de vidrios --}}
                            <div class="col-12 mt-4">
                                <div class="grupo-titulo">Características</div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="cantidad_hojas" class="form-label">Nro. de hojas</label>
                                <select
                                    id="cantidad_hojas"
                                    class="form-select campo-opcion"
                                    wire:model="cantidad_hojas"
                                    aria-label="Cantidad de hojas"
                                >
                                    <option value="">Seleccione</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                                @error('cantidad_hojas')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="cantidad_ventanas" class="form-label">Cantidad de ventanas</label>
                                <input
                                    id="cantidad_ventanas"
                                    type="number"
                                    min="1"
                                    step="1"
                                    inputmode="numeric"
                                    class="form-control campo-dimension"
                                    wire:model="cantidad_ventanas"
                                    aria-label="Cantidad de ventanas"
                                >
                                @error('cantidad_ventanas')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="option_revestimiento" class="form-label">Color de vidrios</label>
                                <select
                                    id="option_revestimiento"
                                    class="form-select campo-opcion"
                                    wire:model="option_revestimiento"
                                    aria-label="Color de vidrios"
                                    @if(empty($revestimientos ?? [])) disabled @endif
                                >
                                    <option value="">Seleccione un revestimiento</option>

                                    @foreach(($revestimientos ?? []) as $revestimiento)
                                        <option value="{{ $revestimiento['id_precio_vidrio'] }}">
                                            {{ $revestimiento['tipo_vidrio'] }}
                                            -
                                            {{ number_format((float) $revestimiento['precio'], 2) }}
                                            Bs
                                        </option>
                                    @endforeach
                                </select>
                                @error('option_revestimiento')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{--
                                CAMPOS ADICIONALES (ejemplo, requiere la propiedad en el componente PHP):

                                <div class="col-12 col-md-8">
                                    <label for="ubicacion" class="form-label">Ubicación / Observación</label>
                                    <input id="ubicacion" type="text" class="form-control" wire:model="ubicacion">
                                    @error('ubicacion')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            --}}

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal"
                            wire:click="cancelarEdicion"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            wire:loading.attr="disabled"
                            wire:target="cotizacion"
                            @if(empty($revestimientos ?? [])) disabled @endif
                        >
                            @if($indice_edicion !== null || $indice_detalle !== null)
                                <i class="ti ti-device-floppy"></i>
                                Guardar cambios
                            @else
                                <i class="ti ti-plus"></i>
                                Añadir
                            @endif
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </form>

    {{-- Abre el modal cuando se edita una ventana desde el detalle de cotización --}}
    <script>
        (function () {
            if (window.__modalCotizacionAbrir) return;
            window.__modalCotizacionAbrir = true;

            document.addEventListener('abrir-modal-cotizacion', function () {
                const boton = document.getElementById('abrir-modal-preliminar');
                if (boton) boton.click();
            });
        })();
    </script>

    {{-- Cierra el modal solo si el guardado salió bien (sin errores de validación) --}}
    <script>
        (function () {
            if (window.__modalCotizacionListo) return;
            window.__modalCotizacionListo = true;

            let esperandoCierre = false;
            let hooksRegistrados = false;

            document.addEventListener('submit', function (e) {
                if (e.target && e.target.id === 'form-cotizacion') {
                    esperandoCierre = true;
                }
            }, true);

            function revisarCierre() {
                if (!esperandoCierre) return;
                esperandoCierre = false;

                setTimeout(function () {
                    const modal = document.getElementById('modal-cotizacion-preliminar');
                    if (!modal || !modal.classList.contains('show')) return;

                    const hayErrores = modal.querySelector('.error, .alert-danger');
                    if (hayErrores) return;

                    const cerrar = modal.querySelector('.btn-close');
                    if (cerrar) cerrar.click();
                }, 80);
            }

            function registrarHooks() {
                if (hooksRegistrados || !window.Livewire || typeof Livewire.hook !== 'function') return;
                hooksRegistrados = true;

                // Livewire 3
                Livewire.hook('commit', function (ctx) {
                    if (ctx && typeof ctx.succeed === 'function') {
                        ctx.succeed(revisarCierre);
                    }
                });

                // Livewire 2
                Livewire.hook('message.processed', revisarCierre);
            }

            document.addEventListener('livewire:init', registrarHooks);
            document.addEventListener('livewire:load', registrarHooks);
            registrarHooks();
        })();
    </script>
</div>