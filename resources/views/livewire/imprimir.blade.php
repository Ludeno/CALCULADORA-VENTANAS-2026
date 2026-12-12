<div class="imp">
    <style>
        .imp { --c1:#091D3E; --c2:#1E4A94; --c3:#2F6DC9; --c5:#F6FAFE; font-size:16px; color:var(--c1); }
        .imp-head { display:flex; align-items:center; gap:16px; padding:22px 26px; border-radius:16px; background:linear-gradient(90deg,#EAF2FD,#F6FAFE); border:1px solid #D6E4F7; margin-bottom:20px; }
        .imp-head .ico { width:58px; height:58px; border-radius:14px; background:var(--c3); color:#fff; display:flex; align-items:center; justify-content:center; font-size:28px; }
        .imp-head h2 { margin:0; font-size:26px; font-weight:800; }
        .imp-head p { margin:2px 0 0; color:#35507a; }
        .imp-card { background:#fff; border:1px solid #D6E4F7; border-radius:16px; padding:20px; }
        .imp-filtros { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:12px; margin-bottom:18px; }
        .imp-filtros input { height:46px; border:1px solid #BFD3EE; border-radius:10px; padding:0 14px; font-size:16px; color:var(--c1); background:#fff; width:100%; }
        .imp-btn { height:46px; padding:0 22px; border:0; border-radius:10px; background:var(--c2); color:#fff; font-weight:700; font-size:16px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:6px; text-decoration:none; }
        .imp-btn:hover { background:var(--c1); color:#fff; }
        .imp-btn.sec { background:#fff; color:var(--c1); border:1px solid #BFD3EE; }
        .imp-btn.sec:hover { background:var(--c5); color:var(--c1); }
        .imp-tabla { width:100%; border-collapse:collapse; font-size:16px; }
        .imp-tabla thead th { background:var(--c2); color:#fff; padding:14px 16px; text-align:left; font-weight:700; }
        .imp-tabla thead th:first-child { border-radius:10px 0 0 0; }
        .imp-tabla thead th:last-child { border-radius:0 10px 0 0; text-align:center; }
        .imp-tabla td { padding:14px 16px; border-bottom:1px solid #E1ECF9; }
        .imp-tabla tbody tr:hover { background:var(--c5); }
        .imp-tabla .num { font-weight:700; }
        .imp-tabla .der { text-align:right; }
        .imp-acc { display:flex; gap:8px; justify-content:center; }
        .imp-acc button { width:40px; height:36px; border:0; border-radius:8px; background:var(--c3); color:#fff; font-size:16px; cursor:pointer; }
        .imp-acc button:hover { background:var(--c1); }
        .imp-pie { display:flex; justify-content:space-between; align-items:center; margin-top:16px; color:#35507a; flex-wrap:wrap; gap:10px; }
        .imp-pag { display:flex; gap:6px; flex-wrap:wrap; }
        .imp-pag button { min-width:36px; height:36px; border:1px solid #BFD3EE; border-radius:8px; background:#fff; color:var(--c1); cursor:pointer; font-size:15px; }
        .imp-pag button.act { background:var(--c2); color:#fff; border-color:var(--c2); }
        .imp-pag button:disabled { opacity:.4; cursor:default; }
        .imp-vacio { text-align:center; padding:30px; color:#35507a; }
        @media (max-width:900px){ .imp-filtros{ grid-template-columns:1fr 1fr; } }

        /* Vista previa */
        .imp-modal { position:fixed; inset:0; background:rgba(9,29,62,.55); z-index:2000; display:flex; align-items:center; justify-content:center; padding:20px; }
        .imp-modal-box { background:#fff; border-radius:16px; width:100%; max-width:1050px; max-height:96vh; overflow:auto; }
        .imp-modal-top { padding:18px 24px; background:linear-gradient(90deg,#EAF2FD,#F6FAFE); border-bottom:1px solid #D6E4F7; }
        .imp-modal-top h3 { margin:0; font-size:22px; font-weight:800; }
        .imp-modal-top p { margin:0; color:#35507a; }
        .imp-modal-body { display:grid; grid-template-columns:260px 1fr; gap:20px; padding:20px 24px; }
        .imp-conf { border:1px solid #D6E4F7; border-radius:12px; overflow:hidden; align-self:start; }
        .imp-conf h4 { margin:0; background:var(--c2); color:#fff; padding:12px 16px; font-size:16px; }
        .imp-conf div { padding:14px 16px; }
        .imp-conf label { display:block; font-weight:700; margin-bottom:6px; }
        .imp-conf select { width:100%; height:42px; border:1px solid #BFD3EE; border-radius:8px; padding:0 10px; font-size:16px; }
        .imp-visor { width:100%; height:70vh; border:0; border-radius:12px; background:#33415c; }
        .imp-modal-pie { display:flex; justify-content:center; gap:12px; padding:0 24px 22px; flex-wrap:wrap; }
        @media (max-width:800px){ .imp-modal-body{ grid-template-columns:1fr; } }
    </style>

    <div class="imp-head">
        <div class="ico"><i class="ti ti-printer"></i></div>
        <div>
            <h2>Imprimir {{ $info['titulo'] }}</h2>
            <p>{{ $info['texto'] }}</p>
        </div>
    </div>

    <div class="imp-card">
        @if ($error)
            <div class="alert alert-danger mb-3">{{ $error }}</div>
        @endif

        <div class="imp-filtros">
            <input type="text" wire:model.live.debounce.300ms="buscar" placeholder="Buscar por número, cliente o celular...">
            <input type="date" wire:model.live="desde" title="Desde">
            <input type="date" wire:model.live="hasta" title="Hasta">
            <button type="button" class="imp-btn sec" wire:click="limpiar"><i class="ti ti-x"></i> Limpiar</button>
        </div>

        <div style="overflow-x:auto">
            <table class="imp-tabla">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Celular</th>
                        <th class="der">Total Bs</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $d)
                        <tr wire:key="doc-{{ $d['id'] }}">
                            <td class="num">{{ $d['id'] }}</td>
                            <td>{{ $d['cliente'] }}</td>
                            <td>{{ $d['fecha_texto'] }}</td>
                            <td>{{ $d['celular'] ?: '-' }}</td>
                            <td class="der">{{ number_format($d['total'], 2, ',', '.') }}</td>
                            <td>
                                <div class="imp-acc">
                                    <button type="button" wire:click="abrirVista({{ $d['id'] }})" title="Ver"><i class="ti ti-eye"></i></button>
                                    <button type="button" wire:click="abrirVista({{ $d['id'] }})" title="Imprimir"><i class="ti ti-printer"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="imp-vacio">No se encontraron cotizaciones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="imp-pie">
            <span>Mostrando {{ $inicio }} - {{ $fin }} de {{ $total }} registros</span>
            <div class="imp-pag">
                <button wire:click="irPagina(1)" @disabled($pagina <= 1)>«</button>
                <button wire:click="irPagina({{ $pagina - 1 }})" @disabled($pagina <= 1)>‹</button>
                <button class="act">{{ $pagina }}</button>
                <button wire:click="irPagina({{ $pagina + 1 }})" @disabled($pagina >= $totalPaginas)>›</button>
                <button wire:click="irPagina({{ $totalPaginas }})" @disabled($pagina >= $totalPaginas)>»</button>
            </div>
        </div>
    </div>

    @if ($doc)
        <div class="imp-modal" wire:click.self="cerrarVista">
            <div class="imp-modal-box">
                <div class="imp-modal-top">
                    <h3>Vista previa</h3>
                    <p>Cotización N° {{ $doc['id'] }} · {{ $doc['cliente'] }}</p>
                </div>

                <div class="imp-modal-body">
                    <div class="imp-conf">
                        <h4>Configuración de impresión</h4>
                        <div>
                            <label>Tipo de documento</label>
                            <select wire:model.live="tipoDoc">
                                @foreach ($tipos as $ruta => $nombre)
                                    <option value="{{ $ruta }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <iframe id="imp-visor" class="imp-visor"
                            wire:key="visor-{{ $doc['id'] }}-{{ $clave }}"
                            src="{{ $urlPdf }}"></iframe>
                </div>

                <div class="imp-modal-pie">
                    <button type="button" class="imp-btn"
                            onclick="var f=document.getElementById('imp-visor'); f.contentWindow.focus(); f.contentWindow.print();">
                        <i class="ti ti-printer"></i> Imprimir
                    </button>
                    <a href="{{ $urlPdf }}" target="_blank" class="imp-btn sec"><i class="ti ti-external-link"></i> Abrir en otra pestaña</a>
                    <button type="button" class="imp-btn sec" wire:click="cerrarVista"><i class="ti ti-x"></i> Cerrar</button>
                </div>
            </div>
        </div>
    @endif
</div>