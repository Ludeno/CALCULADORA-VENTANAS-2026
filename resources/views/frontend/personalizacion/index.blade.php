@extends('tablar::page')

@section('title', 'Personalización del Sistema')

@section('content')
    <style>
        /* Letras más grandes y tarjetas con más presencia en toda la personalización */
        .personalizacion { font-size: 1.2rem; }
        .personalizacion .fs-6 { font-size: 1.15rem !important; }
        .personalizacion .fs-5 { font-size: 1.25rem !important; }
        .personalizacion .fs-4 { font-size: 1.4rem !important; }
        .personalizacion .fs-3 { font-size: 1.7rem !important; }
        .personalizacion .fs-2 { font-size: 2rem !important; }
        .personalizacion h2 { font-size: 2.4rem; }
        .personalizacion .form-label { font-size: 1.35rem; margin-bottom: .5rem; }
        .personalizacion .form-control,
        .personalizacion .form-select { font-size: 1.3rem; padding: .8rem 1rem; }
        .personalizacion .btn { font-size: 1.3rem; }
        .personalizacion .breadcrumb { font-size: 1.2rem; }
        .personalizacion .alert { font-size: 1.3rem; }
        .personalizacion .card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, .08);
        }

        /* Pantalla de inicio */
        .pz-card { transition: transform .2s ease, box-shadow .2s ease; }
        .pz-card:hover { transform: translateY(-6px); box-shadow: 0 14px 34px rgba(15, 23, 42, .16) !important; }
        .pz-icono {
            width: 76px; height: 76px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
        }
        .pz-icono i { font-size: 2.4rem; }
        .pz-hero {
            border-radius: 22px; padding: 2rem 2.25rem; color: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .18);
        }
        .pz-hero-logo {
            width: 120px; height: 120px; background: #fff; border-radius: 20px;
            display: flex; align-items: center; justify-content: center; padding: 10px;
        }
        .pz-hero-logo img { max-width: 100%; max-height: 100%; }
        .pz-hero-nombre { font-size: 2.3rem; font-weight: 700; line-height: 1.2; }
        .pz-hero-sub { font-size: 1.35rem; opacity: .92; }
        .pz-chip {
            background: rgba(255, 255, 255, .2); border-radius: 999px;
            padding: .4rem 1rem; font-size: 1.15rem;
        }
    </style>

    <div class="page-body">
        <div class="container-xl personalizacion">
            @if ($seccion === 'inicio')
                @include('frontend.personalizacion.inicio')
            @else
                <livewire:dynamic-component :is="'configuracion.personalizacion.' . $seccion" :key="$seccion" />
            @endif
        </div>
    </div>
@endsection