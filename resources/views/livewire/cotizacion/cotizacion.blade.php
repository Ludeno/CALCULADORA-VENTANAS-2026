<div>
    <style>
        .cotizacion-principal {font-family:Arial,sans-serif;min-width:0;width:100%;}
        .cotizacion-seccion {background:#fff;border:1px solid #cfe0f7;border-radius:14px;padding:15px;margin-bottom:14px;min-width:0;}
        .cotizacion-cliente {margin-bottom:14px;min-width:0;}
        .cotizacion-encabezado {background:linear-gradient(90deg,#102f65,#1e52a5);padding:11px;text-align:center;color:#fff;font-size:18px;font-weight:800;line-height:1.4;border-radius:8px 8px 0 0;}
        .cotizacion-principal h4 {font-size:18px;font-weight:700;color:#102f65;}

        /* Banner superior */
        .cot-banner {display:flex;align-items:center;flex-wrap:wrap;gap:14px;background:linear-gradient(90deg,#0b2f73,#1558c7);color:#fff;border-radius:14px;padding:18px 22px;margin-bottom:14px;}
        .cot-banner-icono {width:56px;height:56px;border-radius:12px;background:#fff;color:#0b2f73;display:flex;align-items:center;justify-content:center;font-size:32px;flex:0 0 auto;}
        .cot-banner-texto {flex:1 1 260px;min-width:0;}
        .cot-banner-texto h2 {margin:0;font-size:24px;font-weight:800;color:#fff;line-height:1.25;}
        .cot-banner-texto p {margin:4px 0 0;font-size:15px;opacity:.92;}
        .cot-banner-dato {display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.12);border-radius:10px;padding:10px 18px;}
        .cot-banner-dato i {font-size:30px;}
        .cot-banner-dato small {display:block;font-size:14px;opacity:.9;line-height:1.2;}
        .cot-banner-dato strong {display:block;font-size:19px;font-weight:800;line-height:1.3;}

        /* Barra "Detalle de Cotización" + botón Añadir Ventana */
        .cot-barra-detalle {display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#fff;border:1px solid #cfe0f7;border-radius:14px;padding:12px 18px;margin-bottom:14px;}
        .cot-barra-detalle h3 {margin:0;font-size:22px;font-weight:800;color:#0b2f73;display:flex;align-items:center;gap:12px;}
        .cot-barra-detalle h3 i {font-size:30px;}
        .cot-btn-anadir {display:inline-flex;align-items:center;gap:8px;background:#0a56c8;color:#fff;border:0;border-radius:10px;padding:12px 22px;font-size:18px;font-weight:800;cursor:pointer;box-shadow:0 2px 6px rgba(10,86,200,.35);}
        .cot-btn-anadir:hover,.cot-btn-anadir:focus {background:#0847a8;color:#fff;}
        .cot-btn-anadir i {font-size:22px;}

        @media(max-width:575.98px){
            .cotizacion-seccion{padding:10px}
            .cot-banner-texto h2{font-size:20px}
            .cot-btn-anadir{width:100%;justify-content:center}
        }
    </style>

    <div class="cotizacion-principal">
        <div class="cot-banner">
            <div class="cot-banner-icono"><i class="ti ti-layout-board-split"></i></div>
            <div class="cot-banner-texto">
                <h2>Cotización Preliminar de Ventanas</h2>
                <p>Revisa los datos de tu cotización y el precio total de los productos.</p>
            </div>
            <div class="cot-banner-dato">
                <i class="ti ti-calendar-event"></i>
                <div>
                    <small>Fecha de cotización</small>
                    <strong>{{ now()->format('d/m/Y') }}</strong>
                </div>
            </div>
            <div class="cot-banner-dato">
                <i class="ti ti-file-text"></i>
                <div>
                    <small>N° de cotización</small>
                    {{-- Lo rellena resultado.blade.php con @teleport --}}
                    <strong id="cot-numero-arriba" wire:ignore></strong>
                </div>
            </div>
        </div>

        {{-- Datos del cliente (los rellena resultado.blade.php con @teleport) --}}
        <div class="cotizacion-seccion cotizacion-cliente" id="cot-cliente-arriba" wire:ignore></div>

        <div class="cot-barra-detalle">
            <h3><i class="ti ti-layout-board-split"></i> Detalle de Cotización</h3>
            {{-- Aquí aparece el botón "+ Añadir Ventana" (lo dibuja formulario.blade.php con @teleport) --}}
            <div id="cot-boton-anadir" wire:ignore></div>
        </div>

        <div id="seccion-medidas">
            <livewire:cotizacion.body.formulario />
        </div>

        <div class="cotizacion-seccion">
            <livewire:cotizacion.body.resultado />
        </div>
    </div>
</div>