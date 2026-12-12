<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    | Here you can change the default title of your admin panel.
    |
    */

    'title' => 'Tablar',
    'title_prefix' => '',
    'title_postfix' => '',
    'bottom_title' => 'Tablar',
    'current_version' => 'v11.11',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    */

    'logo' => '<b>Tab</b>LAR',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'assets/tablar-logo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Views Path
    |--------------------------------------------------------------------------
    */

    'views_path' => null,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    | Se mantiene el diseño original con el menú lateral izquierdo.
    */

    'layout' => 'combo',
    //boxed, combo, condensed, fluid, fluid-vertical, horizontal,
    //navbar-overlap, navbar-sticky, rtl, vertical,
    //vertical-right, vertical-transparent

    'layout_light_sidebar' => true,
    'layout_light_topbar' => false,
    'layout_enable_top_header' => false,

    /*
    |--------------------------------------------------------------------------
    | Sticky Navbar
    |--------------------------------------------------------------------------
    */

    'sticky_top_nav_bar' => false,

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    */

    'classes_body' => '',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    'use_route_url' => true,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password.request',
    'password_email_url' => 'password.email',
    'profile_url' => false,
    'setting_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Display Alert
    |--------------------------------------------------------------------------
    */

    'display_alert' => false,

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    | Menú principal de la Calculadora de Ventanas.
    | Se conservan las rutas existentes.
    */

    'menu' => [

        // INICIO
        [
            'text' => 'Inicio',
            'icon' => 'ti ti-home',
            'url' => 'inicio',
        ],

        // COTIZACIONES
        [
            'text' => 'Cotizaciones',
            'icon' => 'ti ti-calculator',
            'submenu' => [
                [
                    'text' => 'Cotización preliminar',
                    'url' => 'cotizacion',
                    'icon' => 'ti ti-file-text',
                ],
                [
                    'text' => 'Cotizaciones aprobadas',
                    'url' => 'ventanas',
                    'icon' => 'ti ti-file-invoice',
                ],
            ],
        ],

        // INFORMES
        // INFORMES
        [
              'text' => 'Informes',
               'icon' => 'ti ti-report-analytics',
                'url' => 'informes',
        ],

        // SEGUIMIENTO DE CLIENTES
        [
            'text' => 'Seguimiento',
            'icon' => 'ti ti-address-book',
            'url' => 'seguimiento',
        ],

        // PRECIOS
        [
            'text' => 'Precios',
            'icon' => 'ti ti-currency-dollar',
            'url' => 'configuracion',
        ],

        // SOLICITUD    
        // SOLICITUD
        [
            'text' => 'Solicitud',
            'icon' => 'ti ti-clipboard-list',
            'url' => 'solicitudes',
        ],

        // IMPRIMIR
       [
            'text' => 'Imprimir',
            'route' => 'imprimir',
            'icon' => 'ti ti-printer',
        ],

        // PERSONALIZACIÓN: ruta pendiente de implementar.
        // PERSONALIZACIÓN DEL SISTEMA
        [
            'text' => 'Personalización del sistema',
            'icon' => 'ti ti-settings',
            'url' => 'personalizacion-sistema',
        ],

        // SALIR
        [
            'text' => 'Salir',
            'icon' => 'ti ti-logout',
            'url' => '#',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    | Se mantienen los filtros originales de Tablar.
    */

    'filters' => [
        TakiElias\Tablar\Menu\Filters\GateFilter::class,
        TakiElias\Tablar\Menu\Filters\HrefFilter::class,
        TakiElias\Tablar\Menu\Filters\SearchFilter::class,
        TakiElias\Tablar\Menu\Filters\ActiveFilter::class,
        TakiElias\Tablar\Menu\Filters\ClassesFilter::class,
        TakiElias\Tablar\Menu\Filters\LangFilter::class,
        TakiElias\Tablar\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Vite
    |--------------------------------------------------------------------------
    */

    'vite' => true,

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */

    'livewire' => false,
];