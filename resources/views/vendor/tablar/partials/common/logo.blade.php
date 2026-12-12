@php
    try {
        $pzCfg = \App\Models\ConfiguracionSistema::first();
    } catch (\Throwable $e) {
        $pzCfg = null;
    }

    $pzLogoUrl = $pzCfg?->logo_url;
    $pzNombreSis = $pzCfg?->nombre_sistema ?: config('tablar.title', 'Tablar');
@endphp
<a href="{{ url('/inicio') }}">
    @if ($pzLogoUrl)
        <img src="{{ $pzLogoUrl }}" alt="{{ $pzNombreSis }}"
             style="max-height: 44px; max-width: 100%; width: auto; height: auto;"
             class="navbar-brand-image">
    @else
        <img src="{{ asset(config('tablar.auth_logo.img.path','assets/logo.svg')) }}" width="110" height="32"
             alt="{{ $pzNombreSis }}"
             class="navbar-brand-image">
    @endif
</a>