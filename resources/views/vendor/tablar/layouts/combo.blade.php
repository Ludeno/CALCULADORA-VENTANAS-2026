@php
    $layoutData['cssClasses'] = 'navbar navbar-vertical navbar-expand-lg';
@endphp

@section('body')
<body>
    <div class="page">

        <!-- Sidebar original -->
        @include('tablar::partials.navbar.sidebar')

        @include('tablar::partials.header.sidebar-top')

        <div class="page-wrapper">

            <!-- Contenido original -->
            @hasSection('content')
                @yield('content')
            @endif

            <!-- Errores y pie de página originales -->
            @include('tablar::error')
            @include('tablar::partials.footer.bottom')

        </div>

        <!-- BOTONES DE NAVEGACIÓN GLOBAL -->
        <div class="navegacion-rapida">

            <!-- Volver al inicio del sistema -->
            <a href="{{ auth()->user()?->rol === 'cliente' ? route('inicio') : url('/dashboard') }}"
               class="nav-rapida-btn nav-inicio"
               title="Ir al inicio del sistema"
               aria-label="Ir al inicio del sistema">
                <i class="ti ti-home"></i>
                <span>Inicio</span>
            </a>

            <!-- Volver arriba de la página actual -->
            <button type="button"
                    id="btn-volver-arriba"
                    class="nav-rapida-btn nav-arriba"
                    title="Volver arriba"
                    aria-label="Volver arriba">
                <i class="ti ti-arrow-up"></i>
                <span>Arriba</span>
            </button>

        </div>

    </div>

    <style>
        /* Navegación flotante */
        .navegacion-rapida {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-rapida-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 110px;
            min-height: 44px;
            padding: 10px 14px;
            border: 0;
            border-radius: 9px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .15);
            transition: transform .2s ease;
        }

        .nav-rapida-btn:hover {
            transform: translateY(-2px);
            color: #ffffff;
        }

        .nav-rapida-btn i {
            font-size: 20px;
        }

        /* Azul oscuro original */
        .nav-inicio {
            background-color: #102f65;
        }

        /* Azul de tu escala original */
        .nav-arriba {
            background-color: #2563bd;
        }

        /* Pantallas pequeñas */
        @media (max-width: 767.98px) {
            .navegacion-rapida {
                right: 12px;
                bottom: 12px;
                gap: 8px;
            }

            .nav-rapida-btn {
                min-width: 44px;
                width: 44px;
                height: 44px;
                padding: 8px;
            }

            .nav-rapida-btn span {
                display: none;
            }
        }

        /* ==========================================
           DISTRIBUCIÓN CORREGIDA DE TABLAR
           El margen se ajusta al ancho real del menú
        ========================================== */

        :root {
            --ancho-menu: 0px;
        }

        .page > .page-wrapper {
            min-width: 0;
            box-sizing: border-box;
        }

        /* ESCRITORIO */
        @media (min-width: 992px) {

            .page:has(> .menu-ventanas.navbar-vertical) {
                display: block !important;
            }

            .page:has(> .menu-ventanas.navbar-vertical)
            > .page-wrapper {
                margin-left: var(--ancho-menu) !important;
                width: auto !important;
                max-width: none !important;
                transition: margin-left .2s ease;
            }
        }

        /* TABLETS Y CELULARES */
        @media (max-width: 991.98px) {

            .page > .page-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }

        /* CONTENIDO DE TODOS LOS MÓDULOS */
        .page-wrapper .container,
        .page-wrapper .container-fluid,
        .page-wrapper .container-xl,
        .page-wrapper .card,
        .page-wrapper .card-body {
            min-width: 0;
            box-sizing: border-box;
        }

        /* TABLAS RESPONSIVE */
        .page-wrapper .table-responsive {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* ==========================================
           LETRA MÁS GRANDE EN TODO EL SISTEMA
           (solo el contenido; no cambia el menú lateral)
        ========================================== */

        .page-wrapper {
            font-size: 1.125rem;
        }

        .page-wrapper .form-label {
            font-size: 1.125rem;
            font-weight: 700;
        }

        .page-wrapper .form-control,
        .page-wrapper .form-select {
            font-size: 1.125rem;
            min-height: 48px;
        }

        .page-wrapper .btn {
            font-size: 1.125rem;
            min-height: 46px;
            padding-left: 1.1rem;
            padding-right: 1.1rem;
        }

        .page-wrapper .btn.btn-sm {
            font-size: 1rem;
            min-height: 40px;
        }

        .page-wrapper .table > :not(caption) > * > * {
            font-size: 1.1rem;
            padding: 0.85rem 0.75rem;
        }

        .page-wrapper .table thead th {
            font-size: 1rem;
        }

        .page-wrapper .nav-tabs .nav-link {
            font-size: 1.25rem;
        }

        .page-wrapper .card-title {
            font-size: 1.5rem;
        }

        .page-wrapper .page-title {
            font-size: 2rem;
        }

        .page-wrapper .page-pretitle {
            font-size: 0.9rem;
        }

        .page-wrapper .badge {
            font-size: 0.95rem;
        }

        .page-wrapper .alert {
            font-size: 1.1rem;
        }

        .page-wrapper .modal-title {
            font-size: 1.35rem;
        }

        .page-wrapper .text-secondary,
        .page-wrapper .text-muted {
            font-size: 1.05rem;
        }

    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const botonArriba = document.getElementById('btn-volver-arriba');

            if (!botonArriba) return;

            botonArriba.addEventListener('click', function () {

                // Regresa al inicio de la página actual
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                // También regresa al inicio si el contenido
                // utiliza un contenedor con desplazamiento propio
                document.querySelectorAll('.page-wrapper, .page-body')
                    .forEach(function (contenedor) {
                        if (contenedor.scrollTop > 0) {
                            contenedor.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
                        }
                    });

            });

        });
    </script>

    <script>
        (function () {

            function ajustarMenu() {
                const menu = document.querySelector('.page > .navbar-vertical');
                let ancho = 0;

                if (menu && window.innerWidth >= 992) {
                    const estilo = getComputedStyle(menu);
                    const flotante = estilo.position === 'fixed' || estilo.position === 'absolute';

                    if (flotante && estilo.display !== 'none') {
                        // right = parte visible real (0 si el menú está oculto/contraído)
                        ancho = Math.max(0, Math.round(menu.getBoundingClientRect().right));
                    }
                }

                document.documentElement.style.setProperty('--ancho-menu', ancho + 'px');
            }

            document.addEventListener('DOMContentLoaded', function () {
                const menu = document.querySelector('.page > .navbar-vertical');

                ajustarMenu();

                window.addEventListener('resize', ajustarMenu);
                window.addEventListener('load', ajustarMenu);

                if (menu) {
                    if (window.ResizeObserver) {
                        new ResizeObserver(ajustarMenu).observe(menu);
                    }
                    menu.addEventListener('transitionend', ajustarMenu);
                }

                // Al abrir/contraer el menú
                document.addEventListener('click', function () {
                    setTimeout(ajustarMenu, 60);
                    setTimeout(ajustarMenu, 350);
                });
            });

        })();
    </script>

</body>
@stop