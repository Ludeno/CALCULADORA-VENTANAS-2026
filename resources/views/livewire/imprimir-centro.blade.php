@php
    // un tono distinto de la escala azul para cada tarjeta
    $tonos = [
        ['#17418b', '#2563bd'],
        ['#1e52a5', '#468ed4'],
        ['#102f65', '#2563bd'],
        ['#2563bd', '#468ed4'],
        ['#091d3e', '#1e52a5'],
    ];
@endphp

<div class="imc">
    <style>
        .imc { --a1:#091d3e; --a2:#102f65; --a3:#17418b; --a4:#1e52a5; --a5:#2563bd; --a6:#468ed4; --a7:#8ac9ed; --a8:#d4e6f7; --a9:#eaf3fc; --a10:#f6fafe; color:var(--a1); font-size:16px; }

        /* ===== Encabezado ===== */
        .imc-head {
            position:relative; overflow:hidden; display:flex; align-items:center; gap:24px;
            padding:32px 38px; border-radius:22px; margin-bottom:30px; color:#fff;
            background:linear-gradient(110deg, var(--a1) 0%, var(--a3) 55%, var(--a5) 100%);
            box-shadow:0 14px 32px rgba(16,47,101,.28);
        }
        .imc-head::before, .imc-head::after { content:""; position:absolute; border-radius:50%; background:rgba(255,255,255,.07); }
        .imc-head::before { width:320px; height:320px; right:-80px; top:-140px; }
        .imc-head::after { width:200px; height:200px; left:38%; bottom:-130px; }
        .imc-head .ico {
            position:relative; z-index:1; width:82px; height:82px; border-radius:22px; flex:0 0 auto;
            background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.32);
            display:flex; align-items:center; justify-content:center; font-size:42px;
            box-shadow:0 0 0 8px rgba(255,255,255,.06);
        }
        .imc-head .txt { position:relative; z-index:1; flex:1; }
        .imc-head .pre { font-size:13px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:var(--a7); margin-bottom:2px; }
        .imc-head h2 { margin:0; font-size:36px; font-weight:800; letter-spacing:.3px; color:#fff; }
        .imc-head p { margin:6px 0 0; font-size:18px; color:var(--a8); }
        .imc-head .ilus { position:relative; z-index:1; width:210px; flex:0 0 auto; animation:imcFlota 4s ease-in-out infinite; }
        @keyframes imcFlota { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-8px); } }

        /* ===== Tarjetas ===== */
        .imc-grid { display:flex; flex-wrap:wrap; justify-content:center; gap:26px; }
        .imc-card {
            position:relative; overflow:hidden; flex:0 1 calc(33.333% - 18px); min-width:270px;
            background:linear-gradient(180deg, var(--a10) 0%, #fff 55%); border:1px solid var(--a8); border-radius:22px;
            padding:38px 28px 28px; text-align:center;
            box-shadow:0 4px 14px rgba(16,47,101,.07);
            transition:transform .25s, box-shadow .25s, border-color .25s;
            animation:imcEntra .55s both; animation-delay:calc(var(--i) * 90ms);
        }
        @keyframes imcEntra { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:translateY(0); } }
        .imc-card::before { content:""; position:absolute; left:0; right:0; top:0; height:7px; background:linear-gradient(90deg, var(--c-a), var(--c-b)); }
        .imc-card:hover { transform:translateY(-8px); box-shadow:0 20px 40px rgba(16,47,101,.22); border-color:var(--a7); }

        .imc-card .fondo {
            position:absolute; right:-18px; bottom:-22px; font-size:150px; line-height:1;
            color:var(--c-a); opacity:.06; pointer-events:none; transform:rotate(-12deg); transition:transform .3s, opacity .3s;
        }
        .imc-card:hover .fondo { opacity:.1; transform:rotate(-4deg) scale(1.08); }

        .imc-card .icono-wrap {
            position:relative; width:104px; height:104px; margin:0 auto 20px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            background:radial-gradient(circle, rgba(138,201,237,.35) 0%, rgba(138,201,237,0) 70%);
        }
        .imc-card .icono-wrap::before {
            content:""; position:absolute; inset:2px; border-radius:50%; border:2px dashed var(--a7); opacity:.8;
            transition:transform .8s;
        }
        .imc-card:hover .icono-wrap::before { transform:rotate(90deg); }
        .imc-card .icono {
            position:relative; width:80px; height:80px; border-radius:22px; color:#fff; font-size:40px;
            display:flex; align-items:center; justify-content:center;
            background:linear-gradient(135deg, var(--c-a), var(--c-b));
            box-shadow:0 10px 20px rgba(16,47,101,.28); transition:transform .25s;
        }
        .imc-card:hover .icono { transform:scale(1.08) rotate(-4deg); }

        .imc-card h3 { position:relative; margin:0 0 8px; font-size:24px; font-weight:800; color:var(--a2); }
        .imc-card p { position:relative; margin:0 0 26px; font-size:16px; line-height:1.5; color:#475569; min-height:48px; }

        .imc-card a {
            position:relative; display:flex; align-items:center; justify-content:center; gap:12px; padding:14px 18px;
            border-radius:14px; background:linear-gradient(90deg, var(--a2), var(--a4)); color:#fff;
            font-size:17px; font-weight:800; text-decoration:none; box-shadow:0 6px 14px rgba(16,47,101,.25);
            transition:filter .2s, box-shadow .2s;
        }
        .imc-card a .flecha {
            width:28px; height:28px; border-radius:50%; background:rgba(255,255,255,.22);
            display:flex; align-items:center; justify-content:center; font-size:16px; transition:transform .2s, background .2s;
        }
        .imc-card a:hover { filter:brightness(1.12); box-shadow:0 10px 20px rgba(16,47,101,.32); color:#fff; }
        .imc-card a:hover .flecha { transform:translateX(5px); background:rgba(255,255,255,.34); }

        @media (max-width:980px){ .imc-head .ilus{ display:none; } .imc-card{ flex-basis:calc(50% - 13px); } }
        @media (max-width:620px){
            .imc-card{ flex-basis:100%; }
            .imc-head{ padding:22px; gap:14px; }
            .imc-head .ico{ width:62px; height:62px; font-size:32px; }
            .imc-head h2{ font-size:28px; }
            .imc-head p{ font-size:16px; }
        }
        @media (prefers-reduced-motion: reduce){ .imc *, .imc-card { animation:none !important; transition:none !important; } }
    </style>

    <div class="imc-head">
        <div class="ico"><i class="ti ti-printer"></i></div>
        <div class="txt">
            <div class="pre">Calculadora L20 - L25</div>
            <h2>Imprimir</h2>
            <p>Selecciona el tipo de documento que deseas imprimir.</p>
        </div>

        {{-- ilustración de impresora --}}
        <svg class="ilus" viewBox="0 0 220 170" fill="none" aria-hidden="true">
            <rect x="68" y="6" width="84" height="72" rx="7" fill="#fff" fill-opacity=".96"/>
            <rect x="80" y="20" width="60" height="5" rx="2.5" fill="#8ac9ed"/>
            <rect x="80" y="32" width="46" height="5" rx="2.5" fill="#d4e6f7"/>
            <rect x="80" y="44" width="54" height="5" rx="2.5" fill="#d4e6f7"/>
            <rect x="28" y="62" width="164" height="70" rx="16" fill="#eaf3fc"/>
            <path d="M28 78a16 16 0 0 1 16-16h132a16 16 0 0 1 16 16v4H28v-4Z" fill="#8ac9ed"/>
            <circle cx="166" cy="102" r="6" fill="#1e8e5a"/>
            <rect x="46" y="96" width="60" height="8" rx="4" fill="#bcd6f1"/>
            <rect x="60" y="112" width="100" height="50" rx="5" fill="#fff" stroke="#8ac9ed" stroke-width="2"/>
            <rect x="72" y="124" width="62" height="5" rx="2.5" fill="#2563bd"/>
            <rect x="72" y="136" width="76" height="5" rx="2.5" fill="#d4e6f7"/>
            <rect x="72" y="148" width="48" height="5" rx="2.5" fill="#d4e6f7"/>
        </svg>
    </div>

    <div class="imc-grid">
        @foreach ($tarjetas as $i => $t)
            @php $tono = $tonos[$i % count($tonos)]; @endphp
            <div class="imc-card" style="--c-a: {{ $tono[0] }}; --c-b: {{ $tono[1] }}; --i: {{ $i }};">
                <i class="ti {{ $t['icono'] }} fondo"></i>

                <div class="icono-wrap">
                    <div class="icono"><i class="ti {{ $t['icono'] }}"></i></div>
                </div>

                <h3>{{ $t['titulo'] }}</h3>
                <p>{{ $t['texto'] }}</p>

                <a href="{{ $t['url'] }}">
                    Acceder
                    <span class="flecha"><i class="ti ti-arrow-right"></i></span>
                </a>
            </div>
        @endforeach
    </div>
</div>