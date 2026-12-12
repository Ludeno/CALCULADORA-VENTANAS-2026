@php
    // Si hay más de 2 migas (Inicio / Personalización / Sección), se muestra el botón para volver.
    $totalMigas = count($migas);
    $volverUrl = $totalMigas > 2 ? $migas[$totalMigas - 2][1] : null;
    $volverTexto = $totalMigas > 2 ? $migas[$totalMigas - 2][0] : null;
@endphp

<div class="mb-4">
    @if ($volverUrl)
        <a href="{{ $volverUrl }}" class="btn btn-outline-primary btn-lg mb-4">
            <i class="ti ti-arrow-left me-2"></i> Volver a {{ $volverTexto }}
        </a>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar avatar-xl bg-{{ $color }} text-white rounded-3 shadow">
                <i class="ti ti-{{ $icono }} fs-1"></i>
            </span>
            <div>
                <h2 class="fw-bold mb-1">{{ $titulo }}</h2>
                <div class="text-secondary fs-4">{{ $subtitulo }}</div>
            </div>
        </div>

        <ol class="breadcrumb mb-0">
            @foreach ($migas as $miga)
                <li class="breadcrumb-item {{ $miga[1] ? '' : 'active' }}">
                    @if ($miga[1])
                        <a href="{{ $miga[1] }}">{{ $miga[0] }}</a>
                    @else
                        {{ $miga[0] }}
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</div>