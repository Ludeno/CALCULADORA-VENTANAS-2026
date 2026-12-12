<div class="cot-resultado">
    <style>
        .cot-resultado { width:100%; min-width:0; font-family:Arial,sans-serif; color:#102f65; font-size:15px; }
        .cot-resultado .cot-datos { margin-bottom:22px; }
        .cot-resultado .cot-encabezado { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:16px; }
        .cot-resultado .cot-encabezado h4 { font-size:18px; font-weight:800; color:#102f65; margin:0; }
        .cot-resultado .cot-fecha { font-size:16px; font-weight:600; }
        .cot-resultado .cot-aviso-edicion { display:flex; align-items:center; gap:10px; background:#eaf3fc; border:1.5px solid #468ed4; border-radius:10px; color:#0b2f73; padding:12px 16px; margin-bottom:16px; font-size:16px; font-weight:800; }
        .cot-resultado .cot-aviso-edicion i { font-size:22px; }
        .cot-resultado .form-label { font-size:16px; font-weight:700; color:#102f65; margin-bottom:8px; }
        .cot-resultado .form-control { width:100%; min-height:52px; font-size:17px; border:1.5px solid #8ac9ed; border-radius:7px; color:#102f65; padding:10px 13px; }
        .cot-resultado .form-control:focus { border-color:#2563bd; outline:2px solid #468ed4; outline-offset:1px; }
        .cot-resultado .text-danger { display:block; margin-top:5px; font-size:13px; }
        .cot-resultado .cot-tabla-contenedor { max-width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
        .cot-resultado .cot-tabla { width:100%; min-width:1100px; border-collapse:separate; border-spacing:0; font-family:Arial,sans-serif; font-size:15px; color:#102f65; border-radius:14px; overflow:hidden; }
        .cot-resultado .cot-tabla th, .cot-resultado .cot-tabla td { border-bottom:1px solid #dbe6f3; border-right:1px solid #dbe6f3; padding:14px 9px; text-align:center; vertical-align:middle; background:#fff; font-weight:700; }
        .cot-resultado .cot-tabla th:last-child, .cot-resultado .cot-tabla td:last-child { border-right:0; }
        .cot-resultado .cot-tabla thead th { background:#0d3b8c; color:#fff; font-weight:800; border-color:rgba(255,255,255,.18); }
        .cot-resultado .cot-tabla thead tr.cot-fila-titulo th { background:#0b2f73; font-size:19px; letter-spacing:.02em; padding:16px; }
        .cot-resultado .cot-tabla thead tr.cot-fila-sub th { background:#1558c7; }
        .cot-resultado .cot-tabla .celda-amarilla { background:#fff; }
        .cot-resultado .cot-tabla .celda-naranja { background:#fff; }
        .cot-resultado .cot-tabla .celda-total { background:#0b2f73; color:#fff; font-weight:800; font-size:17px; }
        .cot-resultado .cot-tabla .fila-vacia td { height:52px; }
        .cot-resultado .cot-tabla tbody tr:hover td:not(.celda-amarilla):not(.celda-naranja):not(.celda-total) { background:#f3f8fd; }
        .cot-resultado .cot-botones { display:flex; flex-wrap:wrap; gap:12px; margin-top:20px; }
        .cot-resultado .cot-botones .btn, .cot-resultado .cot-tabla .btn { min-height:46px; padding:10px 15px; font-size:14px; font-weight:700; }
        .cot-resultado .cot-tabla .acciones-fila { display:flex; gap:8px; justify-content:center; }
        .cot-resultado .cot-tabla .btn-icono { min-height:38px; width:42px; padding:0; display:inline-flex; align-items:center; justify-content:center; border-radius:8px; color:#fff; }
        .cot-resultado .cot-tabla .btn-icono.btn-editar { background:#1769e0; border-color:#1769e0; }
        .cot-resultado .cot-tabla .btn-icono.btn-borrar { background:#e53935; border-color:#e53935; }
        .cot-resultado .cot-tabla .btn-icono i { font-size:19px; margin:0; }
        .cot-resultado .btn:focus-visible { outline:3px solid #102f65; outline-offset:2px; }
        .cot-resultado .btn-primary { background:#0b2f73; border-color:#0b2f73; color:#fff; border-radius:10px; }
        .cot-resultado .btn-primary:disabled { background:#b7cdea; border-color:#b7cdea; color:#fff; opacity:1; }
        .cot-resultado .btn-outline-primary.cot-ver-todas { background:#fff; border-radius:10px; }
        .cot-resultado .btn-outline-primary.cot-cancelar-edicion { background:#fff; border-radius:10px; }
        .cot-resultado .btn-primary:hover, .cot-resultado .btn-primary:focus { background:#17418b; border-color:#17418b; }
        .cot-resultado .btn-outline-primary { color:#1e52a5; border-color:#468ed4; }
        .cot-resultado .btn-outline-primary:hover, .cot-resultado .btn-outline-primary:focus { background:#1e52a5; border-color:#1e52a5; color:#fff; }
        @media(max-width:575.98px) {
            .cot-resultado .cot-encabezado h4, .cot-resultado .cot-titulo { font-size:19px; }
            .cot-resultado .form-control { font-size:14px; min-height:50px; }
            .cot-resultado .cot-botones { flex-direction:column; }
            .cot-resultado .cot-botones .btn { width:100%; }
        }
    </style>

    {{-- Los campos siguen perteneciendo al componente Resultado. --}}
    @teleport('#cot-cliente-arriba')
        <div class="cot-resultado">
            {{-- Aviso azul: solo aparece cuando se está editando una cotización --}}
            @if($editando_id)
                <div class="cot-aviso-edicion">
                    <i class="ti ti-edit"></i>
                    <span>Editando cotización N° {{ $editando_id }}</span>
                </div>
            @endif

            <div class="cot-datos" id="seccion-cliente">
                <div class="cot-encabezado">
                    <h4>DATOS DEL CLIENTE</h4>
                    <span class="cot-fecha">Fecha: {{ now()->format('d/m/Y') }}</span>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cot-nombre" class="form-label">Nombre</label>
                        <input id="cot-nombre" type="text" class="form-control" wire:model="nombre" autocomplete="given-name">
                        @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cot-celular" class="form-label">Celular</label>
                        <input id="cot-celular" type="tel" class="form-control" wire:model="celular" autocomplete="tel" inputmode="tel">
                        @error('celular') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    @endteleport

    {{-- N° de cotización en el banner superior --}}
    @teleport('#cot-numero-arriba')
        <span>
            @if($editando_id || $ultima_cotizacion)
                COT-{{ str_pad((string) ($editando_id ?: $ultima_cotizacion), 6, '0', STR_PAD_LEFT) }}
            @else
                Nueva
            @endif
        </span>
    @endteleport
    <div class="table-responsive cot-tabla-contenedor" role="region" aria-label="Detalle de cotización" tabindex="0">
        <table class="cot-tabla">
            <thead>
                <tr class="cot-fila-titulo">
                    <th colspan="11">COTIZACIÓN PRELIMINAR DE VENTANAS CORREDIZAS</th>
                </tr>
                <tr>
                    <th rowspan="2">ITEM</th><th rowspan="2">DETALLE</th><th rowspan="2">N.º</th>
                    <th colspan="2">DIMENSIONES</th>
                    <th>NRO. HOJAS</th>
                    <th>CANTIDAD</th>
                    <th>COLOR DE VIDRIOS</th>
                    <th>LÍNEA</th>
                    <th rowspan="2">SUBTOTAL (Bs)</th><th rowspan="2">ACCIONES</th>
                </tr>
                <tr class="cot-fila-sub">
                    <th>ALTO (m)</th><th>ANCHO (m)</th>
                    <th>HOJAS</th>
                    <th>VENTANAS</th>
                    <th>VIDRIOS</th>
                    <th>ALUMINIO</th>
                </tr>
            </thead>
            <tbody>
                @foreach($presupuesto as $index => $ventana)
                    @php
                        $informe = $ventana['informe_de_presupuesto'] ?? [];
                        $dimension = $informe['dimension_de_la_ventana'] ?? [];
                        $cabecera = $ventana['computos_metricos_cm']['cabecera'] ?? ($ventana['computos_metricos_m']['cabecera'] ?? []);
                        $hojas = $informe['nro_de_hojas'] ?? ($cabecera['nro_de_hojas'] ?? null);
                        $vidrio = $cabecera['tipo_de_vidrio'] ?? null;
                        $linea = $cabecera['linea'] ?? null;
                    @endphp
                    <tr data-cotizacion-fila>
                        <td>{{ $index + 1 }}</td>
                        <td>Ventana corrediza</td>
                        <td>{{ $index + 1 }}</td>
                        <td class="celda-amarilla">{{ isset($dimension['alto']) ? number_format((float) $dimension['alto'], 2, '.', '') : '-' }}</td>
                        <td class="celda-amarilla">{{ isset($dimension['ancho']) ? number_format((float) $dimension['ancho'], 2, '.', '') : '-' }}</td>
                        <td class="celda-naranja">{{ $hojas ?? '-' }}</td>
                        <td>{{ $informe['cantidad'] ?? '-' }}</td>
                        <td class="celda-naranja">{{ $vidrio ?? '-' }}</td>
                        <td>{{ $linea !== null ? (is_numeric($linea) ? 'Línea ' . ($linea + 0) : $linea) : '-' }}</td>
                        <td>{{ number_format($informe['precio_unitario_bs'] ?? 0, 2) }}</td>
                        <td>
                            <div class="acciones-fila">
                                <button type="button" class="btn btn-sm btn-icono btn-editar"
                                        wire:click="editar_presupuesto({{ $index }})"
                                        title="Editar" aria-label="Editar ventana {{ $index + 1 }}">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-icono btn-borrar"
                                        wire:click="borrar_presupuesto({{ $index }})"
                                        wire:confirm="¿Eliminar la ventana {{ $index + 1 }} del detalle de cotización?"
                                        title="Eliminar" aria-label="Eliminar ventana {{ $index + 1 }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @if(empty($presupuesto))
                    <tr class="fila-vacia">
                        <td colspan="11">Aún no hay ventanas. Añada una y presione "Guardar en Detalle de Cotización".</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="9" class="celda-total" style="text-align:right">COSTO TOTAL EN Bs</td>
                    <td class="celda-total">{{ number_format($total, 2) }}</td>
                    <td class="celda-total"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="cot-botones mt-4 d-flex flex-wrap gap-2">
        <a href="{{ route('ventanas.index') }}" class="btn btn-outline-primary cot-ver-todas"><i class="ti ti-list"></i> Ver todas las cotizaciones</a>

        @if($editando_id)
            {{-- GUARDAR CAMBIOS: actualiza la misma cotización (mismo N°) --}}
            <button type="button" class="btn btn-primary" wire:click="guardar_cambios" wire:loading.attr="disabled" wire:target="guardar_cambios">
                <i class="ti ti-device-floppy"></i> Guardar cambios
            </button>

            {{-- CANCELAR EDICIÓN: vuelve a la lista sin guardar nada --}}
            <button type="button" class="btn btn-outline-primary cot-cancelar-edicion"
                    wire:click="cancelar_edicion"
                    wire:confirm="¿Cancelar la edición? No se guardará ningún cambio.">
                <i class="ti ti-x"></i> Cancelar edición
            </button>
        @else
            {{-- GUARDAR: solo guarda --}}
            <button type="button" class="btn btn-primary" wire:click="guardar_cotizaciones" wire:loading.attr="disabled" wire:target="guardar_cotizaciones">
                <i class="ti ti-device-floppy"></i> Guardar
            </button>
        @endif

        {{-- IMPRIMIR: solo imprime la cotización ya guardada (PDF en pestaña nueva) --}}
        @if($ultima_cotizacion)
            <a href="{{ route('pdf.cotizacion', ['cotizacion' => $ultima_cotizacion]) }}" target="_blank" rel="noopener" class="btn btn-primary">
                <i class="ti ti-printer"></i> Imprimir
            </a>
        @else
            <button type="button" class="btn btn-primary" disabled title="{{ $editando_id ? 'Primero guarde los cambios' : 'Primero guarde la cotización' }}">
                <i class="ti ti-printer"></i> Imprimir
            </button>
        @endif
        <button type="button" class="btn btn-primary"
                onclick="
                    const nombre = document.getElementById('cot-nombre').value.trim();
                    let celular = document.getElementById('cot-celular').value.replace(/[^0-9]/g, '');
                    if (!nombre) { alert('Ingrese el nombre del cliente.'); return; }
                    if (celular.length === 8) celular = '591' + celular;
                    if (!/^591[67][0-9]{7}$/.test(celular)) { alert('Ingrese un número de celular válido.'); return; }
                    const tabla = this.closest('.cot-resultado').querySelector('.cot-tabla');
                    const filas = tabla.querySelectorAll('[data-cotizacion-fila]');
                    if (!filas.length) { alert('Añada y guarde al menos una ventana en el detalle de cotización.'); return; }
                    const nl = String.fromCharCode(10);
                    const partes = ['Hola ' + nombre + ', le saludamos de LUDENO.', '', '*COTIZACIÓN DE VENTANAS DE ALUMINIO*', ''];
                    filas.forEach(function(fila, i) {
                        const c = Array.from(fila.cells, function(celda) { return celda.textContent.trim(); });
                        partes.push('*Ítem ' + (i + 1) + ' - ' + c[1] + '*',
                            'Alto: ' + c[3] + ' m | Ancho: ' + c[4] + ' m',
                            'Hojas: ' + c[5] + ' | Cantidad: ' + c[6],
                            'Vidrio: ' + c[7], 'Aluminio: ' + c[8],
                            'Subtotal: Bs ' + c[9], '');
                    });
                    const total = tabla.querySelector('tr:last-child').cells[1].textContent.trim();
                    partes.push('*TOTAL: Bs ' + total + '*', '', 'Gracias por su preferencia. Quedamos atentos a cualquier consulta.');
                    const mensaje = partes.join(nl);
                    window.open('https://wa.me/' + celular + '?text=' + encodeURIComponent(mensaje), '_blank', 'noopener,noreferrer');
                ">
            <i class="ti ti-brand-whatsapp"></i> Compartir directamente
        </button>
    </div>
    @if(session()->has('guardado'))
        <div class="alert alert-success mt-3">{{ session('guardado') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
</div>