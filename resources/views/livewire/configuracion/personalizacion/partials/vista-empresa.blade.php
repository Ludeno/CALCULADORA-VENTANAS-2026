<div class="text-center mb-4">
    @if ($logo)
        <img src="{{ $logo }}" alt="Logo" style="max-height: 110px; max-width: 100%;">
    @else
        <span class="avatar avatar-xl bg-blue-lt text-blue">
            <i class="ti ti-building fs-1"></i>
        </span>
    @endif

    <h3 class="fw-bold mt-3 mb-1">{{ $nombre ?: 'Nombre de la empresa' }}</h3>

    @if ($razon)
        <div class="text-secondary fs-4">{{ $razon }}</div>
    @endif

    @if ($nit)
        <div class="text-secondary fs-4">NIT: {{ $nit }}</div>
    @endif

    @if ($ciudad)
        <div class="text-secondary fs-4">{{ $ciudad }}</div>
    @endif
</div>

<div class="d-flex flex-column gap-3 fs-4">
    @if ($celular)
        <div class="d-flex align-items-center gap-2">
            <i class="ti ti-phone text-blue fs-2"></i> {{ $celular }}
        </div>
    @endif

    @if ($correo)
        <div class="d-flex align-items-center gap-2">
            <i class="ti ti-mail text-blue fs-2"></i> {{ $correo }}
        </div>
    @endif

    @if ($direccion)
        <div class="d-flex align-items-center gap-2">
            <i class="ti ti-map-pin text-blue fs-2"></i> {{ $direccion }}
        </div>
    @endif
</div>