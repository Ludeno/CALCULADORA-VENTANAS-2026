@php
    $c = \App\Models\ConfiguracionSistema::actual();

    $escala = \App\Support\EscalaColores::menu($c->color_principal);
    $colorInicio = $escala[1]['fondo'];
    $colorFin = $escala[4]['fondo'];

    // tonos de la escala del sistema (se adaptan al color principal de cada empresa)
    $esc = collect($escala)->values();
    $tono = fn ($k) => $esc[min($k, $esc->count() - 1)]['fondo'];

    // [sección, icono, color (ya no se usa), título, descripción, ¿está completo? (null = muestra colores)]
    $tarjetas = [
        ['datos-empresa', 'building', '#2563eb', 'Datos de la empresa',
            'Nombre comercial, razón social, NIT, tipo y descripción.',
            filled($c->nombre_empresa) && filled($c->nit)],
        ['logo-identidad', 'photo', '#ec4899', 'Logo e identidad',
            'Logo, favicon, nombre y eslogan del sistema.',
            filled($c->logo)],
        ['contacto-ubicacion', 'phone', '#16a34a', 'Contacto y ubicación',
            'Correo, celular, teléfono, dirección y ciudad.',
            filled($c->celular) && filled($c->correo) && filled($c->direccion)],
        ['apariencia', 'palette', '#f97316', 'Apariencia',
            'Color del menú lateral y su escala de tonos.',
            null],
    ];
@endphp

<style>
    .pzx {
        --pzx-ease: cubic-bezier(.22, 1, .36, 1);
        --pzx-a: {{ $colorInicio }};
        --pzx-b: {{ $colorFin }};
    }

    /* ---------- BANNER ---------- */
    .pzx-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 2.2rem 2.5rem;
        color: #fff;
        background: linear-gradient(120deg, var(--pzx-a), var(--pzx-b));
        box-shadow: 0 16px 36px rgba(15, 23, 42, .22);
        animation: pzx-hero-in .8s var(--pzx-ease) backwards;
    }
    .pzx-hero::before,
    .pzx-hero::after {
        content: ""; position: absolute; border-radius: 50%;
        background: rgba(255, 255, 255, .08); pointer-events: none;
    }
    .pzx-hero::before { width: 380px; height: 380px; right: -110px; top: -170px; }
    .pzx-hero::after  { width: 230px; height: 230px; left: 38%; bottom: -150px; }
    .pzx-hero > * { position: relative; z-index: 1; }
    @keyframes pzx-hero-in {
        from { opacity: 0; transform: translateY(14px) scale(.985); }
        to   { opacity: 1; transform: none; }
    }

    .pzx-logo {
        width: 128px; height: 128px; flex-shrink: 0;
        background: #fff; border-radius: 24px; padding: 12px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 0 0 8px rgba(255, 255, 255, .16), 0 12px 26px rgba(0, 0, 0, .2);
        animation: pzx-logo-in .7s .25s var(--pzx-ease) backwards;
    }
    .pzx-logo img { max-width: 100%; max-height: 100%; }
    @keyframes pzx-logo-in {
        from { opacity: 0; transform: scale(.85); }
        to   { opacity: 1; transform: none; }
    }

    .pzx-nombre { font-size: 2.4rem; font-weight: 800; line-height: 1.15; letter-spacing: .3px; }
    .pzx-sub    { font-size: 1.3rem; opacity: .92; margin-top: .25rem; }
    .pzx-chip {
        display: inline-flex; align-items: center; gap: .45rem;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .28);
        backdrop-filter: blur(4px);
        border-radius: 999px; padding: .45rem 1.1rem; font-size: 1.1rem;
    }

    /* Ventana corrediza que se abre una sola vez */
    .pzx-ventana { width: 250px; flex-shrink: 0; filter: drop-shadow(0 10px 16px rgba(0, 0, 0, .18)); }
    .pzx-ventana .marco   { fill: none; stroke: #fff; stroke-width: 6; }
    .pzx-ventana .hoja    { fill: rgba(255, 255, 255, .14); stroke: #fff; stroke-width: 3; }
    .pzx-ventana .brillo  { stroke: rgba(255, 255, 255, .55); stroke-width: 3; stroke-linecap: round; }
    .pzx-ventana .manija  { fill: #fff; }
    .pzx-hoja-movil { animation: pzx-deslizar 1.7s .7s var(--pzx-ease) backwards; transform: translateX(-62px); }
    @keyframes pzx-deslizar {
        from { transform: translateX(0); }
        to   { transform: translateX(-62px); }
    }

    /* ---------- TARJETAS ---------- */
    .pzx-card,
    .pzx-card:hover,
    .pzx-card:focus,
    .pzx-card * ,
    .pzx-card:hover * {
        text-decoration: none !important;
    }
    .pzx-card {
        position: relative;
        display: flex; flex-direction: column;
        height: 100%;
        padding: 1.9rem 1.9rem 1.7rem;
        background: linear-gradient(180deg, #f6fafe 0%, #fff 48%);
        border: 1px solid rgba(15, 23, 42, .08);
        border-radius: 22px;
        color: inherit;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .05);
        overflow: hidden;
        transition: transform .4s var(--pzx-ease), box-shadow .4s var(--pzx-ease), border-color .3s;
        animation: pzx-card-in .7s var(--pzx-ease) backwards;
        animation-delay: calc(.85s + var(--i) * .1s);
    }
    @keyframes pzx-card-in {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: none; }
    }

    .pzx-card::before {
        content: ""; position: absolute; left: 0; top: 0; right: 0;
        height: 6px; background: linear-gradient(90deg, var(--tono), var(--tono2));
    }
    .pzx-card:hover, .pzx-card:focus-visible {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, .16);
        border-color: var(--tono2);
        color: inherit;
    }
    .pzx-card:focus-visible { outline: 3px solid var(--tono); outline-offset: 3px; }

    /* icono grande de fondo */
    .pzx-marca {
        position: absolute; right: -16px; bottom: -26px;
        font-size: 170px; line-height: 1; color: var(--tono);
        opacity: .06; transform: rotate(-12deg); pointer-events: none;
        transition: transform .5s var(--pzx-ease), opacity .4s;
    }
    .pzx-card:hover .pzx-marca { opacity: .11; transform: rotate(-4deg) scale(1.08); }

    .pzx-top { display: flex; align-items: center; justify-content: space-between; position: relative; }
    .pzx-icono {
        position: relative;
        width: 78px; height: 78px; border-radius: 22px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; background: linear-gradient(135deg, var(--tono), var(--tono2));
        box-shadow: 0 10px 20px rgba(15, 23, 42, .22);
        transition: transform .45s var(--pzx-ease);
    }
    .pzx-icono::after {
        content: ""; position: absolute; inset: -7px; border-radius: 27px;
        border: 2px dashed var(--tono2); opacity: .45;
    }
    .pzx-icono i { font-size: 2.4rem; }
    .pzx-card:hover .pzx-icono { transform: scale(1.07) rotate(-5deg); }

    .pzx-num {
        font-size: 3rem; font-weight: 800; line-height: 1;
        color: var(--tono); opacity: .16; letter-spacing: -1px;
    }

    .pzx-titulo { position: relative; font-size: 1.95rem; font-weight: 800; margin: 1.5rem 0 .45rem; color: #0f172a; }
    .pzx-texto  { position: relative; font-size: 1.2rem; line-height: 1.5; color: #64748b; margin-bottom: 1.6rem; }

    .pzx-pie {
        position: relative;
        margin-top: auto;
        display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
    }
    .pzx-estado {
        display: inline-flex; align-items: center; gap: .45rem;
        font-size: 1.05rem; font-weight: 700;
        border-radius: 999px; padding: .4rem .95rem;
    }
    .pzx-estado i { font-size: 1.25rem; }
    .pzx-estado.ok        { color: #15803d; background: #dcfce7; }
    .pzx-estado.pendiente { color: #b45309; background: #fef3c7; }

    .pzx-tonos { display: flex; height: 26px; width: 160px; border-radius: 8px; overflow: hidden; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08); }
    .pzx-tonos span { flex: 1; transition: flex .4s var(--pzx-ease); }
    .pzx-card:hover .pzx-tonos span:hover { flex: 2.2; }

    .pzx-ir {
        display: inline-flex; align-items: center; gap: .5rem;
        font-size: 1.12rem; font-weight: 800; color: #fff;
        background: linear-gradient(90deg, var(--tono), var(--tono2));
        border-radius: 999px; padding: .6rem 1.2rem;
        box-shadow: 0 6px 14px rgba(15, 23, 42, .2);
        transition: gap .3s var(--pzx-ease), filter .2s;
    }
    .pzx-ir i { transition: transform .35s var(--pzx-ease); }
    .pzx-card:hover .pzx-ir { gap: .8rem; filter: brightness(1.1); }
    .pzx-card:hover .pzx-ir i { transform: translateX(3px); }

    @media (max-width: 767px) {
        .pzx-hero { padding: 1.5rem; }
        .pzx-nombre { font-size: 1.7rem; }
        .pzx-logo { width: 92px; height: 92px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .pzx *, .pzx *::before, .pzx *::after { animation: none !important; transition: none !important; }
    }
</style>

@include('livewire.configuracion.personalizacion.partials.cabecera', [
    'icono' => 'settings',
    'color' => 'blue',
    'titulo' => 'Personalización del Sistema',
    'subtitulo' => 'Configura la identidad, apariencia y datos de tu empresa.',
    'migas' => [
        ['Inicio', url('/')],
        ['Personalización', null],
    ],
])

<div class="pzx">

    {{-- Banner con los datos actuales de la empresa --}}
    <div class="pzx-hero mb-4">
        <div class="d-flex flex-wrap align-items-center gap-4">

            <div class="pzx-logo">
                @if ($c->logo_url)
                    <img src="{{ $c->logo_url }}" alt="Logo">
                @else
                    <i class="ti ti-building text-secondary" style="font-size: 3.5rem;"></i>
                @endif
            </div>

            <div class="flex-fill">
                <div class="pzx-nombre">{{ $c->nombre_empresa ?: ($c->nombre_sistema ?: 'Tu empresa') }}</div>
                @if ($c->eslogan)
                    <div class="pzx-sub">{{ $c->eslogan }}</div>
                @endif

                <div class="mt-3 d-flex flex-wrap gap-2">
                    @if ($c->celular)
                        <span class="pzx-chip"><i class="ti ti-phone"></i> {{ $c->celular }}</span>
                    @endif
                    @if ($c->correo)
                        <span class="pzx-chip"><i class="ti ti-mail"></i> {{ $c->correo }}</span>
                    @endif
                    @if ($c->ciudad)
                        <span class="pzx-chip"><i class="ti ti-map-pin"></i> {{ $c->ciudad }}</span>
                    @endif
                </div>
            </div>

            {{-- Ventana corrediza: la hoja de la derecha se desliza al cargar --}}
            <svg class="pzx-ventana d-none d-lg-block" viewBox="0 0 240 180" aria-hidden="true">
                <rect class="hoja" x="16" y="16" width="108" height="148" rx="3" />
                <line class="brillo" x1="34" y1="40" x2="62" y2="12" transform="translate(0 20)" />
                <g class="pzx-hoja-movil">
                    <rect class="hoja" x="116" y="16" width="108" height="148" rx="3" />
                    <rect class="manija" x="124" y="78" width="5" height="26" rx="2.5" />
                </g>
                <rect class="marco" x="8" y="8" width="224" height="164" rx="6" />
            </svg>

        </div>
    </div>

    {{-- Tarjetas --}}
    <div class="row g-4">
        @foreach ($tarjetas as $i => $t)
            <div class="col-12 col-md-6">
                <a href="{{ route('personalizacion.sistema', $t[0]) }}"
                   class="pzx-card"
                   style="--tono: {{ $tono(1 + $i) }}; --tono2: {{ $tono(2 + $i) }}; --i: {{ $i }};">

                    <i class="ti ti-{{ $t[1] }} pzx-marca"></i>

                    <div class="pzx-top">
                        <div class="pzx-icono"><i class="ti ti-{{ $t[1] }}"></i></div>
                        <div class="pzx-num">0{{ $i + 1 }}</div>
                    </div>

                    <div class="pzx-titulo">{{ $t[3] }}</div>
                    <div class="pzx-texto">{{ $t[4] }}</div>

                    <div class="pzx-pie">
                        @if ($t[5] === null)
                            <div class="pzx-tonos" title="Escala actual del menú">
                                @foreach ($escala as $tonoMenu)
                                    <span style="background: {{ $tonoMenu['fondo'] }};"></span>
                                @endforeach
                            </div>
                        @else
                            <span class="pzx-estado {{ $t[5] ? 'ok' : 'pendiente' }}">
                                <i class="ti ti-{{ $t[5] ? 'circle-check' : 'alert-circle' }}"></i>
                                {{ $t[5] ? 'Completo' : 'Falta completar' }}
                            </span>
                        @endif

                        <span class="pzx-ir">Configurar <i class="ti ti-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Administración de imágenes de Inicio --}}
    <livewire:configuracion.personalizacion.imagen-inicio />

</div>