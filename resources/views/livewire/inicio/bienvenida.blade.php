
<div>
    <style>
        .inicio-titulo { font-size: 2.8rem; font-weight: 800; line-height: 1.15; }
        .inicio-subtitulo { font-size: 1.6rem; }
        .inicio-hero {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .18);
            aspect-ratio: 16 / 9;
            background: #0f172a;
        }
        .inicio-hero img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .inicio-puntos { display: flex; justify-content: center; gap: 12px; margin-top: 18px; }
        .inicio-punto {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 0;
            padding: 0;
            background: #cbd5e1;
            cursor: pointer;
        }
        .inicio-punto.activo { background: #2563eb; }
        @media (max-width: 767.98px) {
            .inicio-titulo { font-size: 2rem; }
            .inicio-subtitulo { font-size: 1.3rem; }
        }
    </style>

    <div class="page-body">
        <div class="container-xl">

            <div class="mb-4">
                <h1 class="inicio-titulo mb-2">Bienvenido a tu {{ $config->nombre_sistema ?: 'sistema' }}</h1>
                <div class="inicio-subtitulo text-secondary">
                    {{ $config->eslogan ?: 'Calcula, cotiza y organiza tus ventas fácilmente.' }}
                </div>
            </div>

            @if (session()->has('success'))
                <div class="alert alert-success fs-4">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger fs-4">{{ $errors->first() }}</div>
            @endif

            <div wire:key="carrusel-{{ md5(implode('|', $imagenes)) }}"
                 x-data="{ actual: 0, total: {{ count($imagenes) }} }"
                 x-init="if (total > 1) setInterval(() => actual = (actual + 1) % total, 8000)">

                <div class="inicio-hero">
                    @foreach ($imagenes as $i => $url)
                        <img src="{{ $url }}"
                             alt="Imagen de inicio {{ $i + 1 }}"
                             x-show="actual === {{ $i }}"
                             x-transition.opacity.duration.400ms
                             @if ($i > 0) style="display: none;" @endif>
                    @endforeach
                </div>

                @if (count($imagenes) > 1)
                    <div class="inicio-puntos">
                        @foreach ($imagenes as $i => $url)
                            <button type="button"
                                    class="inicio-punto"
                                    :class="{ 'activo': actual === {{ $i }} }"
                                    aria-label="Ver imagen {{ $i + 1 }}"
                                    x-on:click="actual = {{ $i }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
