<!-- =====================================================
     MENÚ LATERAL RESPONSIVO
     SISTEMA CALCULADORA DE VENTANAS - LARAVEL
     DISEÑO BLANCO CON AZULES DESCENDENTES Y MENÚ PLEGABLE
===================================================== -->

@php
    // Color del menú guardado en Personalización > Apariencia (si falla, se usa la escala original).
    try {
        $pzBase = \App\Models\ConfiguracionSistema::first()?->color_principal;
    } catch (\Throwable $e) {
        $pzBase = null;
    }
    $pzEscala = \App\Support\EscalaColores::menu($pzBase);
@endphp

<style>
    /* ==========================================
       1. VARIABLES Y CONTENEDOR PRINCIPAL
    ========================================== */

    .menu-ventanas {
        --menu-ancho: 290px;
        --menu-espacio: 20px;
        --azul-oscuro: #12366e;
        --azul-principal: #1d4ed8;
        --azul-medio: #1e40af;
        --azul-claro: #eff6ff;
        --azul-borde: #bfdbfe;

        background-color: #ffffff !important;
        color: #172554 !important;
        border-right: 2px solid #dbeafe !important;
    }

    .menu-ventanas .container-fluid {
        background-color: #ffffff !important;
    }

    /* ==========================================
       2. LOGOTIPO DEL SISTEMA
    ========================================== */

    .menu-ventanas .navbar-brand,
    .menu-ventanas .navbar-brand a {
        color: #12366e !important;
        font-size: 20px !important;
        font-weight: 800 !important;
        line-height: 1.4;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    /* Separación de los botones respecto a los bordes */
    .menu-ventanas #sidebar-menu {
        padding-left: var(--menu-espacio) !important;
        padding-right: var(--menu-espacio) !important;
        box-sizing: border-box;
    }

    /* ==========================================
       3. ESTRUCTURA DEL MENÚ
    ========================================== */

    .menu-ventanas #sidebar-menu > .navbar-nav {
        width: 100%;
        margin-left: 0 !important;
        margin-right: 0 !important;
        gap: 10px;
        padding-bottom: 20px;
        min-width: 0;
    }

    .menu-ventanas .navbar-nav > .nav-item {
        width: 100%;
        min-width: 0;
    }

    /* ==========================================
       4. BOTONES PRINCIPALES
    ========================================== */

    .menu-ventanas .navbar-nav > .nav-item > .nav-link {
        display: flex;
        align-items: center;
        gap: 10px;

        width: 100%;
        min-height: 60px;
        padding: 14px 15px !important;

        border-radius: 10px;

        color: #ffffff !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        line-height: 1.4;

        white-space: normal;
        overflow-wrap: anywhere;

        transition:
            filter .2s ease,
            box-shadow .2s ease;
    }

    .menu-ventanas .navbar-nav > .nav-item > .nav-link .nav-link-title {
        color: #ffffff !important;
        font-size: inherit !important;
        font-weight: inherit !important;
        line-height: inherit;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    /* ==========================================
       5. ICONOS GRANDES
    ========================================== */

    .menu-ventanas .navbar-nav > .nav-item > .nav-link .nav-link-icon {
        color: #ffffff !important;
        flex-shrink: 0;
    }

    .menu-ventanas .navbar-nav > .nav-item > .nav-link i {
        color: #ffffff !important;
        font-size: 24px !important;
    }

    /* ==========================================
       6. PALETA DESCENDENTE: AZUL MARINO A CELESTE
       Orden definido en config/tablar.php
    ========================================== */

    @foreach ($pzEscala as $i => $tono)
    /* Tono {{ $i + 1 }} */
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item:nth-child({{ $i + 1 }}) > .nav-link {
        background-color: {{ $tono['fondo'] }} !important;
    }
    @if ($tono['texto'] !== '#FFFFFF')
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item:nth-child({{ $i + 1 }}) > .nav-link,
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item:nth-child({{ $i + 1 }}) > .nav-link .nav-link-title,
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item:nth-child({{ $i + 1 }}) > .nav-link .nav-link-icon,
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item:nth-child({{ $i + 1 }}) > .nav-link i {
        color: {{ $tono['texto'] }} !important;
    }
    @endif
    @endforeach

    /* ==========================================
       7. EFECTOS VISUALES
    ========================================== */

    .menu-ventanas .navbar-nav > .nav-item > .nav-link:hover {
        filter: brightness(.85);
        box-shadow: 0 4px 12px rgba(29, 78, 216, .2);
    }

    .menu-ventanas .nav-link:focus-visible,
    .menu-ventanas .dropdown-item:focus-visible,
    .menu-ventanas .navbar-toggler:focus-visible {
        outline: 3px solid #172554 !important;
        outline-offset: 3px;
    }

    /* ==========================================
       8. SUBMENÚ DESPLEGABLE
    ========================================== */

    .menu-ventanas .dropdown-menu {
        overflow-wrap: anywhere;
        background-color: #eff6ff !important;
        border: 1px solid #bfdbfe !important;
        border-radius: 10px;

        max-width: 100%;
        padding: 8px;
    }

    .menu-ventanas .dropdown-menu .dropdown-item,
    .menu-ventanas .dropdown-menu .nav-link {
        color: #17346b !important;
        font-size: 18px !important;
        font-weight: 700 !important;

        min-height: 52px;
        padding: 12px !important;

        line-height: 1.4;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .menu-ventanas .dropdown-menu a:hover {
        background-color: #bfdbfe !important;
        color: #102b5c !important;
        border-radius: 7px;
    }

    /* Submenús de Tablar con nav-item */

    .menu-ventanas .nav-item .nav-item .nav-link {
        color: #17346b !important;
        font-size: 18px !important;
        font-weight: 700 !important;

        min-height: 52px;
        padding: 12px !important;

        line-height: 1.4;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .menu-ventanas .nav-item .nav-item .nav-link:hover {
        background-color: #dbeafe !important;
        border-radius: 7px;
    }

    /* ==========================================
       9. BOTÓN HAMBURGUESA
    ========================================== */

    .menu-ventanas .navbar-toggler {
        min-width: 48px;
        min-height: 48px;

        background-color: #ffffff;
        border: 2px solid #1d4ed8;
        border-radius: 8px;
    }

    .menu-ventanas .navbar-toggler-icon {
        filter: invert(.3);
    }

    /* ==========================================
       10. COMPUTADORAS
    ========================================== */

    @media (min-width: 1200px) {

        .menu-ventanas.navbar-vertical {
            width: var(--menu-ancho);
        }

        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 19px !important;
        }
    }

    /* ==========================================
       11. TABLETAS GRANDES
    ========================================== */

    @media (min-width: 992px) and (max-width: 1199.98px) {

        .menu-ventanas.navbar-vertical {
            width: 270px;
        }

        .menu-ventanas {
            --menu-espacio: 14px;
        }

        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 18px !important;
            padding: 12px !important;
        }

        .menu-ventanas .dropdown-menu .dropdown-item {
            font-size: 17px !important;
        }
    }

    /* ==========================================
       12. TABLETAS PEQUEÑAS Y CELULARES
    ========================================== */

    @media (max-width: 991.98px) {

        .menu-ventanas {
            --menu-espacio: 14px;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100%;

            border-right: none !important;
            border-bottom: 2px solid #dbeafe !important;
        }

        .menu-ventanas .container-fluid {
            width: 100%;
            max-width: 100%;

            padding-left: 15px;
            padding-right: 15px;
        }

        .menu-ventanas .navbar-brand,
        .menu-ventanas .navbar-brand a {
            font-size: 18px !important;
        }

        .menu-ventanas .navbar-nav {
            width: 100%;
            gap: 10px;
        }

        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            width: 100%;
            min-height: 56px;

            padding: 13px 14px !important;
            font-size: 18px !important;
        }

        .menu-ventanas .dropdown-menu {
            max-width: 100%;
        }

        .menu-ventanas .dropdown-menu .dropdown-item,
        .menu-ventanas .dropdown-menu .nav-link {
            font-size: 17px !important;
            min-height: 48px;
        }
    }

    /* ==========================================
       13. CELULARES PEQUEÑOS
    ========================================== */

    @media (max-width: 400px) {

        .menu-ventanas {
            --menu-espacio: 10px;
        }

        .menu-ventanas .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
        }

        .menu-ventanas .navbar-brand,
        .menu-ventanas .navbar-brand a {
            font-size: 17px !important;
        }

        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 18px !important;
            min-height: 56px;
            padding: 12px !important;
        }

        .menu-ventanas .navbar-nav > .nav-item > .nav-link i {
            font-size: 22px !important;
        }

        .menu-ventanas .dropdown-menu .dropdown-item {
            font-size: 17px !important;
        }
    }

    /* ==========================================
       14. ACCESIBILIDAD
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .menu-ventanas .nav-link {
            transition: none !important;
        }
    }


    /* ==========================================
       15. MENÚ PLEGABLE (NO DESAPARECE)
       En escritorio se reduce a una columna de iconos.
       ========================================== */
    .menu-ventanas .menu-toggle-escritorio {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: calc(100% - 40px);
        margin: 8px 20px 12px;
        padding: 12px 10px;
        min-height: 48px;
        border: 2px solid #1d4ed8;
        border-radius: 10px;
        background: #eff6ff;
        color: #12366e;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
    }
    .menu-ventanas .menu-toggle-escritorio:hover { background: #dbeafe; }
    .menu-ventanas .menu-toggle-escritorio:focus-visible {
        outline: 3px solid #172554;
        outline-offset: 2px;
    }

    @media (min-width: 992px) {
        .menu-ventanas.navbar-vertical {
            transition: width .2s ease;
        }
        /* Barra lateral contraída: conserva todos los iconos */
        .menu-ventanas.menu-compacto.navbar-vertical {
            width: 86px !important;
            min-width: 86px !important;
        }
        .menu-ventanas.menu-compacto .container-fluid {
            padding-left: 5px !important;
            padding-right: 5px !important;
        }
        .menu-ventanas.menu-compacto .navbar-brand {
            max-width: 70px;
            overflow: hidden;
            margin-left: auto;
            margin-right: auto;
        }
        .menu-ventanas.menu-compacto .menu-toggle-escritorio {
            width: 56px;
            height: 50px;
            padding: 8px;
            margin: 8px auto 12px;
        }
        .menu-ventanas.menu-compacto .menu-toggle-escritorio span {
            display: none !important;
        }
        .menu-ventanas.menu-compacto #sidebar-menu {
            display: block !important;
            padding-left: 6px !important;
            padding-right: 6px !important;
            overflow: visible;
        }
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav {
            gap: 9px;
            padding-top: 8px !important;
        }
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link {
            display: flex !important;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 55px;
            padding: 10px 5px !important;
            gap: 0;
        }
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link .nav-link-title,
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link .dropdown-toggle,
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link::after {
            display: none !important;
        }
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link .nav-link-icon {
            margin: 0 !important;
            width: auto !important;
            min-width: 0 !important;
        }
        .menu-ventanas.menu-compacto #sidebar-menu > .navbar-nav > .nav-item > .nav-link i {
            font-size: 25px !important;
        }
        /* Los submenús solo se usan con el menú expandido */
        .menu-ventanas.menu-compacto #sidebar-menu .dropdown-menu,
        .menu-ventanas.menu-compacto #sidebar-menu .nav-item .nav-item {
            display: none !important;
        }
    }
    @media (max-width: 991.98px) {
        .menu-ventanas .menu-toggle-escritorio { display: none !important; }
    }


    /* ==========================================
       16. AJUSTES RESPONSIVE SIN CAMBIAR LA PALETA
       Mantiene la escala original de siete azules,
       el espacio lateral y el menú plegable.
    ========================================== */
    .menu-ventanas,
    .menu-ventanas * {
        box-sizing: border-box;
    }

    .menu-ventanas {
        --menu-ancho: 290px;
        --menu-espacio: 20px;
        min-width: 0;
    }

    .menu-ventanas .container-fluid,
    .menu-ventanas #sidebar-menu,
    .menu-ventanas #sidebar-menu > .navbar-nav,
    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item {
        min-width: 0;
        max-width: 100%;
    }

    .menu-ventanas #sidebar-menu > .navbar-nav > .nav-item > .nav-link {
        min-width: 0;
        max-width: 100%;
    }

    .menu-ventanas .nav-link-title {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    /* Conserva los 20px de separación izquierda y derecha en PC. */
    @media (min-width: 1200px) {
        .menu-ventanas.navbar-vertical:not(.menu-compacto) {
            width: 290px !important;
            --menu-espacio: 20px;
        }
    }

    /* Pantallas de escritorio medianas: reduce tamaño, no colores. */
    @media (min-width: 992px) and (max-width: 1199.98px) {
        .menu-ventanas.navbar-vertical:not(.menu-compacto) {
            width: 245px !important;
            --menu-espacio: 14px;
        }
        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 15px !important;
            min-height: 52px;
            padding: 11px 10px !important;
        }
        .menu-ventanas .navbar-nav > .nav-item > .nav-link i {
            font-size: 21px !important;
        }
        .menu-ventanas .dropdown-menu .dropdown-item,
        .menu-ventanas .nav-item .nav-item .nav-link {
            font-size: 15px !important;
        }
        .menu-ventanas .menu-toggle-escritorio {
            font-size: 14px;
            width: calc(100% - 28px);
            margin-left: 14px;
            margin-right: 14px;
        }
    }

    /* Pantallas móviles: menú de ancho completo y botones con margen. */
    @media (max-width: 991.98px) {
        .menu-ventanas {
            --menu-espacio: 14px;
            width: 100% !important;
            max-width: 100% !important;
        }
        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 16px !important;
            min-height: 50px;
            padding: 11px 12px !important;
        }
        .menu-ventanas .navbar-nav > .nav-item > .nav-link i {
            font-size: 21px !important;
        }
        .menu-ventanas .dropdown-menu .dropdown-item,
        .menu-ventanas .nav-item .nav-item .nav-link {
            font-size: 15px !important;
        }
    }

    @media (max-width: 400px) {
        .menu-ventanas { --menu-espacio: 10px; }
        .menu-ventanas .navbar-nav > .nav-item > .nav-link {
            font-size: 15px !important;
            min-height: 48px;
            padding: 10px !important;
        }
    }

    /* No sobrescribir los 86px del modo compacto ni sus iconos. */
    @media (min-width: 992px) {
        .menu-ventanas.menu-compacto.navbar-vertical {
            width: 86px !important;
            min-width: 86px !important;
        }
    }

</style>

<!-- ==========================================
     ESTRUCTURA ORIGINAL DEL SIDEBAR DE TABLAR
========================================== -->

<aside
    class="{{ $layoutData['cssClasses'] ?? 'navbar navbar-vertical navbar-expand-lg' }} menu-ventanas"
    data-bs-theme="light"
>

    <div class="container-fluid">

        <!-- Botón para abrir y cerrar en dispositivos móviles -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu"
            aria-expanded="false"
            aria-label="Abrir o cerrar menú"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Logotipo original -->
        <h1 class="navbar-brand navbar-brand-autodark">
            @include('tablar::partials.common.logo')
        </h1>

        <!-- Elementos originales de Tablar -->
        <div class="navbar-nav flex-row d-lg-none">

            <div class="nav-item d-none d-lg-flex me-3">
                <div class="btn-list">
                    @include('tablar::partials.header.header-button')
                </div>
            </div>

            <div class="d-none d-lg-flex">
                @include('tablar::partials.header.theme-mode')
                @include('tablar::partials.header.notifications')
            </div>

            @include('tablar::partials.header.top-right')

        </div>

        <!-- Control para contraer o expandir la barra lateral en computadora -->
        <button
            type="button"
            class="menu-toggle-escritorio"
            id="menu-toggle-escritorio"
            aria-controls="sidebar-menu"
            aria-expanded="true"
            aria-label="Contraer menú lateral"
            title="Contraer menú lateral"
        >
            <i class="ti ti-layout-sidebar-left-collapse" aria-hidden="true"></i>
            <span id="menu-toggle-texto">Contraer menú</span>
        </button>

        <!-- Opciones del menú principal -->
        <div class="collapse navbar-collapse" id="sidebar-menu">

            <ul class="navbar-nav pt-lg-3">

                @include('roles.menu')

            </ul>

        </div>

    </div>

</aside>

@if(config('tablar.layout_enable_top_header'))
    @include('tablar::partials.header.sidebar-top')
@endif


<!-- Contrae a iconos; nunca elimina la barra lateral. -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lateral = document.querySelector('aside.menu-ventanas');
        const boton = document.getElementById('menu-toggle-escritorio');
        const texto = document.getElementById('menu-toggle-texto');
        if (!lateral || !boton || !texto) return;

        const opciones = lateral.querySelectorAll('#sidebar-menu > .navbar-nav > .nav-item > .nav-link');
        opciones.forEach(function (enlace) {
            const etiqueta = enlace.textContent.trim().replace(/\s+/g, ' ');
            if (etiqueta) enlace.setAttribute('title', etiqueta);
        });

        function actualizar(compacto) {
            lateral.classList.toggle('menu-compacto', compacto);
            boton.setAttribute('aria-expanded', String(!compacto));
            boton.setAttribute('aria-label', compacto ? 'Expandir menú lateral' : 'Contraer menú lateral');
            boton.setAttribute('title', compacto ? 'Expandir menú lateral' : 'Contraer menú lateral');
            texto.textContent = compacto ? 'Expandir menú' : 'Contraer menú';
            const icono = boton.querySelector('i');
            if (icono) icono.className = compacto
                ? 'ti ti-layout-sidebar-left-expand'
                : 'ti ti-layout-sidebar-left-collapse';
        }

        boton.addEventListener('click', function () {
            actualizar(!lateral.classList.contains('menu-compacto'));
        });

        /* Al seleccionar Cotizaciones en modo compacto, expandir
           primero para permitir utilizar su submenú original. */
        const cotizaciones = lateral.querySelector('#sidebar-menu > .navbar-nav > .nav-item > .nav-link[data-bs-toggle="dropdown"]')
                || lateral.querySelector('#sidebar-menu > .navbar-nav > .nav-item:nth-child(2) > .nav-link');
        if (cotizaciones) {
            cotizaciones.addEventListener('click', function (evento) {
                if (lateral.classList.contains('menu-compacto')) {
                    evento.preventDefault();
                    evento.stopPropagation();
                    actualizar(false);
                }
            });
        }
    });
</script>