@php
    try {
        $pzCfg = \App\Models\ConfiguracionSistema::first();
    } catch (\Throwable $e) {
        $pzCfg = null;
    }

    $pzLogoUrl = $pzCfg?->logo_url;

    $pzNombreSis = $pzCfg?->nombre_sistema
        ?: config('tablar.title', 'Tablar');
@endphp

<!DOCTYPE html>
<html lang="es" data-paleta="ingenieria" data-fondo="ciudad">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Iniciar sesión · {{ $pzNombreSis }}</title>

    <script>
        try {
            var h = document.documentElement,
                p = localStorage.getItem('login-paleta'),
                f = localStorage.getItem('login-fondo');

            if (p) h.setAttribute('data-paleta', p);
            if (f) h.setAttribute('data-fondo', f);
        } catch (e) {}
    </script>

    <style>

        @property --p1 {
            syntax: '<color>';
            inherits: true;
            initial-value: #0a1f44;
        }

        @property --p2 {
            syntax: '<color>';
            inherits: true;
            initial-value: #1d5fd1;
        }

        @property --p3 {
            syntax: '<color>';
            inherits: true;
            initial-value: #5aa9ff;
        }

        @property --acc {
            syntax: '<color>';
            inherits: true;
            initial-value: #ffb703;
        }

        /* PALETAS DE COLORES */

        :root,
        .pitem[data-p="ingenieria"] {
            --p1:#0a1f44;
            --p2:#1d5fd1;
            --p3:#5aa9ff;
            --acc:#ffb703;
        }

        :root[data-paleta="aluminio"],
        .pitem[data-p="aluminio"] {
            --p1:#161d27;
            --p2:#475a73;
            --p3:#a9bdd3;
            --acc:#38bdf8;
        }

        :root[data-paleta="obra"],
        .pitem[data-p="obra"] {
            --p1:#231a14;
            --p2:#d9480f;
            --p3:#ffa94d;
            --acc:#ffd43b;
        }

        :root[data-paleta="esmeralda"],
        .pitem[data-p="esmeralda"] {
            --p1:#04302c;
            --p2:#0f766e;
            --p3:#34d3b4;
            --acc:#fbbf24;
        }

        :root[data-paleta="burdeos"],
        .pitem[data-p="burdeos"] {
            --p1:#3a0a1c;
            --p2:#a3123f;
            --p3:#ff7a95;
            --acc:#fcd34d;
        }

        :root[data-paleta="medianoche"],
        .pitem[data-p="medianoche"] {
            --p1:#050816;
            --p2:#2b2f8f;
            --p3:#7c8cff;
            --acc:#22d3ee;
        }

        :root {
            --card:#ffffff;
            --text:#0f172a;
            --muted:#64748b;
            --line:#d7deea;
            --input:#ffffff;
            --link:var(--p2);
            --ease:cubic-bezier(.2,.8,.2,1);
            --px:0;

            transition:
                --p1 .9s,
                --p2 .9s,
                --p3 .9s,
                --acc .9s;
        }

        :root[data-paleta="medianoche"] {
            --card:#0f1426;
            --text:#e6e9f5;
            --muted:#98a2c3;
            --line:#2a3150;
            --input:#0a0f1f;
            --link:var(--p3);
        }

        * {
            box-sizing:border-box;
            margin:0;
        }

        [hidden] {
            display:none !important;
        }

        html {
            height:100%;
        }

        body {
            min-height:100%;
            font-family:"Segoe UI", system-ui,
                -apple-system, Roboto, Arial, sans-serif;

            color:var(--text);
            background:var(--p1);
            display:grid;
            place-items:center;
            padding:24px;
            overflow-x:hidden;
            position:relative;
        }

        /* ESCENA DE FONDO */

        .cielo {
            position:fixed;
            inset:0;
            z-index:0;

            background:
                radial-gradient(
                    60% 50% at 80% 100%,
                    color-mix(in srgb, var(--acc) 42%, transparent),
                    transparent 70%
                ),
                radial-gradient(
                    40% 35% at 12% 105%,
                    color-mix(in srgb, var(--p3) 35%, transparent),
                    transparent 70%
                ),
                linear-gradient(
                    180deg,
                    var(--p1) 0%,
                    color-mix(in srgb, var(--p2) 62%, var(--p1)) 58%,
                    color-mix(in srgb, var(--p3) 48%, var(--p2)) 100%
                );
        }

        .plano {
            position:fixed;
            inset:0;
            z-index:0;
            pointer-events:none;
            opacity:.85;

            background-image:
                linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px),
                linear-gradient(rgba(255,255,255,.13) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.13) 1px, transparent 1px);

            background-size:
                40px 40px,
                40px 40px,
                200px 200px,
                200px 200px;

            -webkit-mask-image:
                linear-gradient(180deg,#000 0%, transparent 80%);

            mask-image:
                linear-gradient(180deg,#000 0%, transparent 80%);

            animation:pan 50s linear infinite;
            transition:opacity .6s;
        }

        @keyframes pan {
            to {
                background-position:
                    200px 200px,
                    200px 200px,
                    200px 200px,
                    200px 200px;
            }
        }

        [data-fondo="plano"] .plano {
            opacity:1;
            -webkit-mask-image:none;
            mask-image:none;
        }

        .capa {
            position:fixed;
            left:-2%;
            bottom:0;
            width:104%;
            height:52vh;
            z-index:1;
            pointer-events:none;
            overflow:visible;

            transition:
                transform .7s var(--ease),
                opacity .6s;
        }

        .c1 {
            transform:translateX(calc(var(--px) * 6px));
        }

        .c2 {
            transform:translateX(calc(var(--px) * 16px));
        }

        .c3 {
            transform:translateX(calc(var(--px) * 30px));
        }

        [data-fondo="plano"] .capa {
            opacity:0;
        }

        .c1 .b {
            fill:color-mix(in srgb, var(--p3) 35%, var(--p1));
            opacity:.45;
        }

        .c2 .b {
            fill:color-mix(in srgb, var(--p2) 22%, var(--p1));
            opacity:.92;
        }

        .c3 .b {
            fill:color-mix(in srgb, var(--p1) 88%, #000);
        }

        .v {
            fill:rgba(255,255,255,.07);
        }

        .lit {
            fill:var(--acc);
            animation:tilila 6s ease-in-out infinite;
        }

        @keyframes tilila {
            0%,100% { opacity:.25; }
            50% { opacity:1; }
        }

        .and {
            fill:none;
            stroke:var(--acc);
            stroke-opacity:.6;
            stroke-width:1.5;
        }

        /* GRUA TORRE */

        .grua {
            fill:none;
            stroke:var(--acc);
            stroke-width:2;
            stroke-linejoin:round;
        }

        .grua .peso {
            fill:var(--acc);
            fill-opacity:.55;
            stroke:none;
        }

        .jib {
            transform-origin:1330px 40px;
            animation:giro 20s ease-in-out infinite alternate;
        }

        @keyframes giro {
            to { transform:scaleX(.3); }
        }

        .troley {
            animation:troley 13s ease-in-out infinite alternate;
        }

        @keyframes troley {
            to { transform:translateX(-120px); }
        }

        .cable {
            transform-origin:1485px 56px;
            animation:cable 6s ease-in-out infinite alternate;
            stroke-width:1.2;
        }

        @keyframes cable {
            to { transform:scaleY(1.8); }
        }

        .carga {
            animation:carga 6s ease-in-out infinite alternate;
        }

        @keyframes carga {
            to { transform:translateY(40px); }
        }

        .carga rect {
            fill:rgba(255,255,255,.35);
            stroke:#fff;
            stroke-width:1.2;
        }

        .carga path {
            stroke:#fff;
            stroke-width:1;
        }

        .aviso {
            fill:#ff4d4d;
            stroke:none;
            animation:parpadea 1.6s steps(2,end) infinite;
        }

        @keyframes parpadea {
            50% { opacity:.1; }
        }

        .polvo {
            position:fixed;
            inset:0;
            z-index:1;
            overflow:hidden;
            pointer-events:none;
        }

        .polvo i {
            position:absolute;
            bottom:-20px;
            border-radius:50%;
            background:rgba(255,255,255,.6);
            animation:sube linear infinite;
        }

        @keyframes sube {
            0% {
                transform:translate(0,0);
                opacity:0;
            }

            10% {
                opacity:.8;
            }

            100% {
                transform:translate(40px,-110vh);
                opacity:0;
            }
        }

        /* CONTROLES DE FONDO Y PALETA */

        .dock {
            position:fixed;
            top:16px;
            right:16px;
            z-index:20;
            display:flex;
            gap:10px;
            align-items:center;
            animation:baja .8s .6s var(--ease) both;
        }

        @keyframes baja {
            from {
                opacity:0;
                transform:translateY(-18px);
            }
        }

        .seg,
        .pbtn {
            background:rgba(255,255,255,.16);
            border:1px solid rgba(255,255,255,.35);
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            color:#fff;
            border-radius:999px;
        }

        .seg {
            display:flex;
            padding:4px;
        }

        .seg button {
            border:0;
            background:transparent;
            color:#fff;
            font:inherit;
            font-size:.8rem;
            font-weight:600;
            padding:6px 13px;
            border-radius:999px;
            cursor:pointer;
            transition:background .25s, color .25s;
        }

        .seg button.on {
            background:#fff;
            color:#0f172a;
        }

        .paleta {
            position:relative;
        }

        .pbtn {
            display:flex;
            align-items:center;
            gap:9px;
            padding:7px 13px 7px 9px;
            font:inherit;
            font-size:.82rem;
            font-weight:600;
            cursor:pointer;
            transition:background .25s;
        }

        .pbtn:hover {
            background:rgba(255,255,255,.26);
        }

        .pbtn > svg {
            width:14px;
            height:14px;
            transition:transform .3s var(--ease);
        }

        .paleta.abierto .pbtn > svg {
            transform:rotate(180deg);
        }

        .sw {
            display:flex;
            gap:3px;
        }

        .sw i {
            width:9px;
            height:20px;
            border-radius:4px;
            display:block;
            box-shadow:0 0 0 1px rgba(255,255,255,.35);
        }

        .sw i:nth-child(1) {
            background:var(--p1);
        }

        .sw i:nth-child(2) {
            background:var(--p2);
        }

        .sw i:nth-child(3) {
            background:var(--p3);
        }

        .sw i:nth-child(4) {
            background:var(--acc);
        }

        .pmenu {
            position:absolute;
            right:0;
            top:calc(100% + 10px);
            width:236px;
            padding:8px;
            background:rgba(10,16,32,.88);
            backdrop-filter:blur(16px);
            -webkit-backdrop-filter:blur(16px);
            border:1px solid rgba(255,255,255,.18);
            border-radius:18px;
            box-shadow:0 24px 50px rgba(0,0,0,.45);

            opacity:0;
            visibility:hidden;
            transform:translateY(-8px) scale(.96);
            transform-origin:top right;

            transition:
                opacity .25s,
                transform .3s var(--ease),
                visibility .25s;
        }

        .paleta.abierto .pmenu {
            opacity:1;
            visibility:visible;
            transform:none;
        }

        .pmenu small {
            display:block;
            color:rgba(255,255,255,.55);
            font-size:.7rem;
            letter-spacing:.08em;
            text-transform:uppercase;
            padding:6px 10px 8px;
        }

        .pitem {
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
            padding:9px 10px;
            border:0;
            border-radius:12px;
            background:transparent;
            color:#fff;
            font:inherit;
            font-size:.88rem;
            cursor:pointer;
            text-align:left;
            transition:background .2s, transform .2s;
        }

        .pitem:hover {
            background:rgba(255,255,255,.1);
            transform:translateX(3px);
        }

        .pitem .pn {
            flex:1;
        }

        .pitem svg {
            width:16px;
            height:16px;
            opacity:0;
            transform:scale(.4);
            transition:all .25s cubic-bezier(.3,1.7,.5,1);
            color:var(--acc);
        }

        .pitem.on svg {
            opacity:1;
            transform:none;
        }

        .dock button:focus-visible,
        .pitem:focus-visible {
            outline:2px solid #fff;
            outline-offset:2px;
        }

        /* TARJETA PRINCIPAL */

        .shell {
            position:relative;
            z-index:5;
            width:100%;
            max-width:980px;
            display:grid;
            grid-template-columns:1.05fr 1fr;
            border-radius:28px;
            overflow:hidden;

            box-shadow:
                0 40px 90px rgba(0,0,0,.45),
                0 0 0 1px rgba(255,255,255,.18);

            animation:entra .9s var(--ease) both;
        }

        @keyframes entra {
            from {
                opacity:0;
                transform:translateY(46px) scale(.95);
            }
        }

        .shell.error {
            animation:
                entra .9s var(--ease) both,
                sacude .55s .9s;
        }

        @keyframes sacude {
            10%,90% { transform:translateX(-3px); }
            20%,80% { transform:translateX(5px); }
            30%,50%,70% { transform:translateX(-8px); }
            40%,60% { transform:translateX(8px); }
        }

        .shell::after {
            content:"";
            position:absolute;
            inset:0;
            pointer-events:none;
            z-index:3;

            background:radial-gradient(
                420px circle at var(--mx,30%) var(--my,20%),
                rgba(255,255,255,.16),
                transparent 45%
            );
        }

        .rev {
            opacity:0;
            transform:translateY(20px);
            animation:rev .7s var(--ease) forwards;
        }

        @keyframes rev {
            to {
                opacity:1;
                transform:none;
            }
        }

        .d1 { animation-delay:.45s; }
        .d2 { animation-delay:.6s; }
        .d3 { animation-delay:.75s; }
        .d4 { animation-delay:.9s; }
        .d5 { animation-delay:1.05s; }
        .d6 { animation-delay:1.2s; }
        .d7 { animation-delay:1.35s; }

        /* PANEL DE MARCA */

        .marca {
            position:relative;
            overflow:hidden;
            padding:40px 38px;
            color:#fff;
            display:flex;
            flex-direction:column;
            gap:18px;
            justify-content:center;

            background:linear-gradient(
                165deg,
                color-mix(in srgb, var(--p2) 70%, transparent),
                color-mix(in srgb, var(--p1) 88%, transparent)
            );

            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
        }

        .marca::before {
            content:"";
            position:absolute;
            inset:0;
            pointer-events:none;
            opacity:.5;

            background-image:
                linear-gradient(rgba(255,255,255,.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.08) 1px, transparent 1px);

            background-size:28px 28px;

            -webkit-mask-image:
                radial-gradient(circle at 30% 40%, #000, transparent 75%);

            mask-image:
                radial-gradient(circle at 30% 40%, #000, transparent 75%);
        }

        .marca > * {
            position:relative;
            z-index:1;
        }

        .logo-wrap {
            background:#fff;
            border-radius:16px;
            padding:12px 18px;
            display:inline-flex;
            align-self:flex-start;
            box-shadow:0 12px 30px rgba(0,0,0,.25);

            animation:
                logoIn .9s .25s cubic-bezier(.3,1.5,.5,1) both,
                respira 4.5s 1.3s ease-in-out infinite;
        }

        @keyframes logoIn {
            from {
                opacity:0;
                transform:scale(.4) rotate(-14deg);
            }
        }

        @keyframes respira {
            50% {
                transform:translateY(-6px);
            }
        }

        .logo-wrap img {
            max-height:54px;
            max-width:220px;
            width:auto;
            height:auto;
            display:block;
        }

        .marca h2 {
            font-size:1.7rem;
            line-height:1.15;
            font-weight:800;
            letter-spacing:-.3px;
        }

        .linea {
            height:4px;
            width:0;
            border-radius:4px;
            background:var(--acc);
            margin:12px 0;
            animation:raya .8s .9s forwards;
        }

        @keyframes raya {
            to { width:56px; }
        }

        .marca p {
            font-size:.98rem;
            line-height:1.5;
            opacity:.92;
            max-width:36ch;
        }

        /* VENTANA ANIMADA */

        .ventana {
            width:100%;
            max-width:270px;
            align-self:center;
            filter:drop-shadow(0 14px 22px rgba(0,0,0,.35));
        }

        .ventana .interior {
            fill:color-mix(in srgb, var(--p1) 55%, var(--p3));
        }

        .cota path {
            fill:none;
            stroke:var(--acc);
            stroke-width:1.2;
            stroke-dasharray:1;
            stroke-dashoffset:1;
            animation:dibuja 1.4s 1.3s forwards;
        }

        .cota text {
            fill:var(--acc);
            font-size:10px;
            font-weight:700;
            opacity:0;

            animation:
                aparece .6s 2.3s forwards,
                late 3s 3s ease-in-out infinite;
        }

        @keyframes dibuja {
            to { stroke-dashoffset:0; }
        }

        @keyframes aparece {
            to { opacity:1; }
        }

        @keyframes late {
            50% { opacity:.55; }
        }

        .hoja {
            animation:desliza 9s ease-in-out infinite;
        }

        @keyframes desliza {
            0%,18% { transform:translateX(0); }
            45%,70% { transform:translateX(-96px); }
            100% { transform:translateX(0); }
        }

        .brillo {
            animation:brillo 6s 2s ease-in-out infinite;
            transform:translateX(0) skewX(-20deg);
        }

        @keyframes brillo {
            0% {
                transform:translateX(0) skewX(-20deg);
            }

            60%,100% {
                transform:translateX(420px) skewX(-20deg);
            }
        }

        .chips {
            list-style:none;
            padding:0;
            display:flex;
            flex-wrap:wrap;
            gap:8px;
        }

        .chips li {
            display:flex;
            align-items:center;
            gap:8px;
            padding:7px 12px;
            font-size:.82rem;
            font-weight:600;

            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.22);
            border-radius:999px;

            transition:
                transform .25s var(--ease),
                background .25s;
        }

        .chips li:hover {
            transform:translateY(-3px);
            background:rgba(255,255,255,.2);
        }

        .chips svg {
            width:16px;
            height:16px;
            color:var(--acc);
            flex-shrink:0;
        }

        /* PANEL DEL FORMULARIO */

        .panel {
            background:var(--card);
            padding:48px 42px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            transition:background .4s, color .4s;
        }

        .panel h1 {
            font-size:1.75rem;
            font-weight:800;
            letter-spacing:-.3px;
        }

        .panel .sub {
            color:var(--muted);
            margin:6px 0 26px;
            font-size:.98rem;
        }

        .campo {
            margin-bottom:18px;
        }

        .campo label {
            display:block;
            font-weight:600;
            font-size:.9rem;
            margin-bottom:7px;
        }

        .entrada {
            position:relative;
        }

        .entrada svg.ico {
            position:absolute;
            left:14px;
            top:50%;
            transform:translateY(-50%);
            width:20px;
            height:20px;
            color:var(--muted);
            pointer-events:none;

            transition:
                color .25s,
                transform .3s cubic-bezier(.3,1.6,.5,1);
        }

        .entrada:focus-within svg.ico {
            color:var(--link);
            transform:translateY(-50%) scale(1.18);
        }

        /* INPUTS Y NUEVO SELECTOR DE ROLES */

        .entrada input,
        .entrada select {
            width:100%;
            height:50px;
            padding:0 46px 0 44px;
            font:inherit;
            font-size:1rem;
            color:var(--text);
            background:var(--input);
            border:1.5px solid var(--line);
            border-radius:12px;
            outline:none;

            transition:
                border-color .25s,
                box-shadow .25s,
                background .4s,
                color .4s,
                transform .25s;
        }

        .entrada input:hover,
        .entrada select:hover {
            border-color:color-mix(
                in srgb,
                var(--p2) 45%,
                var(--line)
            );
        }

        .entrada input:focus,
        .entrada select:focus {
            border-color:var(--p2);
            transform:translateY(-1px);

            box-shadow:0 0 0 4px color-mix(
                in srgb,
                var(--p2) 24%,
                transparent
            );
        }

        .entrada select {
            cursor:pointer;
            padding-right:36px;
        }

        .entrada select option {
            background:var(--input);
            color:var(--text);
        }

        .entrada .barra {
            position:absolute;
            left:14px;
            right:14px;
            bottom:0;
            height:2px;
            border-radius:2px;

            background:linear-gradient(
                90deg,
                var(--p2),
                var(--acc)
            );

            transform:scaleX(0);
            transform-origin:left;
            transition:transform .4s var(--ease);
            pointer-events:none;
        }

        .entrada:focus-within .barra {
            transform:scaleX(1);
        }

        /* MOSTRAR Y OCULTAR CONTRASENA */

        .ojo {
            position:absolute;
            right:6px;
            top:50%;
            transform:translateY(-50%);
            width:38px;
            height:38px;
            border:0;
            background:transparent;
            color:var(--muted);
            border-radius:10px;
            cursor:pointer;
            display:grid;
            place-items:center;

            transition:
                background .2s,
                color .2s,
                transform .2s;
        }

        .ojo:hover {
            color:var(--link);

            background:color-mix(
                in srgb,
                var(--p2) 12%,
                transparent
            );
        }

        .ojo:active {
            transform:translateY(-50%) scale(.88);
        }

        .ojo svg {
            width:20px;
            height:20px;
        }

        .ojo .tachado {
            stroke-dasharray:26;
            stroke-dashoffset:26;
            transition:stroke-dashoffset .3s;
        }

        .ojo[aria-pressed="true"] .tachado {
            stroke-dashoffset:0;
        }

        .caps {
            display:flex;
            align-items:center;
            gap:6px;
            margin-top:7px;
            font-size:.8rem;
            font-weight:600;
            color:#b45309;
            animation:rev .3s var(--ease) both;
        }

        .fila {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin:4px 0 22px;
            font-size:.92rem;
            flex-wrap:wrap;
        }

        .check {
            display:flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
        }

        .check input {
            appearance:none;
            -webkit-appearance:none;
            width:19px;
            height:19px;
            margin:0;
            border:1.5px solid var(--line);
            border-radius:6px;
            background:var(--input);
            display:grid;
            place-items:center;
            cursor:pointer;

            transition:
                background .2s,
                border-color .2s,
                transform .2s;
        }

        .check input::after {
            content:"";
            width:9px;
            height:5px;
            margin-top:-2px;
            border-left:2.5px solid #fff;
            border-bottom:2.5px solid #fff;
            transform:rotate(-45deg) scale(0);

            transition:transform .25s cubic-bezier(.3,1.8,.5,1);
        }

        .check input:checked {
            background:var(--p2);
            border-color:var(--p2);
        }

        .check input:checked::after {
            transform:rotate(-45deg) scale(1);
        }

        .check:hover input {
            transform:scale(1.1);
        }

        .fila a {
            color:var(--link);
            font-weight:600;
            text-decoration:none;

            background:
                linear-gradient(currentColor, currentColor)
                0 100% / 0 2px no-repeat;

            transition:background-size .3s;
        }

        .fila a:hover {
            background-size:100% 2px;
        }

        /* BOTON ENTRAR */

        .btn {
            position:relative;
            overflow:hidden;
            width:100%;
            height:52px;
            border:0;
            border-radius:12px;
            cursor:pointer;
            font:inherit;
            font-size:1.05rem;
            font-weight:700;
            color:#fff;

            background:linear-gradient(
                135deg,
                var(--p2),
                var(--p1)
            );

            box-shadow:0 10px 24px color-mix(
                in srgb,
                var(--p2) 42%,
                transparent
            );

            transition:
                transform .2s,
                box-shadow .3s,
                filter .2s;
        }

        .btn:hover {
            transform:translateY(-3px);
            filter:brightness(1.1);

            box-shadow:0 16px 32px color-mix(
                in srgb,
                var(--p2) 52%,
                transparent
            );
        }

        .btn:active {
            transform:translateY(0) scale(.98);
        }

        .btn::before {
            content:"";
            position:absolute;
            top:0;
            left:-120%;
            width:55%;
            height:100%;

            background:linear-gradient(
                100deg,
                transparent,
                rgba(255,255,255,.45),
                transparent
            );

            transform:skewX(-20deg);
        }

        .btn:hover::before {
            left:150%;
            transition:left .8s;
        }

        .btn .txt {
            display:inline-flex;
            align-items:center;
            gap:8px;
            transition:opacity .2s, transform .2s;
        }

        .btn .txt svg {
            width:18px;
            height:18px;
            transition:transform .25s;
        }

        .btn:hover .txt svg {
            transform:translateX(5px);
        }

        .btn .spin {
            position:absolute;
            inset:0;
            display:grid;
            place-items:center;
            opacity:0;
            transition:opacity .2s;
        }

        .btn .spin i {
            width:22px;
            height:22px;
            border-radius:50%;
            border:3px solid rgba(255,255,255,.4);
            border-top-color:#fff;
            animation:gira .7s linear infinite;
        }

        @keyframes gira {
            to { transform:rotate(360deg); }
        }

        .btn.cargando {
            pointer-events:none;
            filter:saturate(.85);
        }

        .btn.cargando .txt {
            opacity:0;
            transform:translateY(-10px);
        }

        .btn.cargando .spin {
            opacity:1;
        }

        .ripple {
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,.5);
            transform:scale(0);
            animation:rip .6s linear;
            pointer-events:none;
        }

        @keyframes rip {
            to {
                transform:scale(4);
                opacity:0;
            }
        }

        /* MENSAJES */

        .alerta {
            padding:12px 14px;
            border-radius:12px;
            font-size:.93rem;
            margin-bottom:18px;
            animation:rev .5s var(--ease) both;
        }

        .alerta.error {
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fecaca;
        }

        .alerta.ok {
            background:#dcfce7;
            color:#166534;
            border:1px solid #bbf7d0;
        }

        .pie {
            margin-top:24px;
            text-align:center;
            font-size:.82rem;
            color:var(--muted);
        }

        /* DISENO RESPONSIVE */

        @media (max-width:860px) {

            .shell {
                grid-template-columns:1fr;
                max-width:460px;
            }

            .marca {
                padding:24px 26px;
                gap:10px;
            }

            .marca h2 {
                font-size:1.3rem;
            }

            .marca p,
            .linea,
            .ventana,
            .chips {
                display:none;
            }

            .panel {
                padding:30px 26px 26px;
            }

            .dock {
                top:10px;
                right:10px;
                gap:6px;
            }

            .seg {
                display:none;
            }
        }

        @media (max-height:760px) {

            .chips {
                display:none;
            }

        }

        @media (prefers-reduced-motion:reduce) {

            * {
                animation:none !important;
                transition-duration:.01ms !important;
            }

            .rev,
            .dock {
                opacity:1 !important;
                transform:none !important;
            }

            .linea {
                width:56px;
            }

            .cota path {
                stroke-dashoffset:0;
            }

            .cota text {
                opacity:1;
            }
        }

    </style>

</head>

<body>

    {{-- ESCENA DE FONDO --}}

    <div class="cielo"></div>

    <div class="plano"></div>

    <svg class="capa c1"
         id="c1"
         viewBox="0 0 1600 420"
         preserveAspectRatio="xMidYMax slice"
         aria-hidden="true">
    </svg>

    <svg class="capa c2"
         id="c2"
         viewBox="0 0 1600 420"
         preserveAspectRatio="xMidYMax slice"
         aria-hidden="true">
    </svg>

    <svg class="capa c3"
         id="c3"
         viewBox="0 0 1600 420"
         preserveAspectRatio="xMidYMax slice"
         aria-hidden="true">
    </svg>

    <div class="polvo"
         id="polvo"
         aria-hidden="true">
    </div>

    {{-- CONTROLES DE FONDO Y PALETA --}}

    <div class="dock">

        <div class="seg"
             role="group"
             aria-label="Estilo de fondo">

            <button type="button" data-f="ciudad">
                Obra
            </button>

            <button type="button" data-f="plano">
                Plano
            </button>

        </div>

        <div class="paleta" id="paleta">

            <button type="button"
                    class="pbtn"
                    id="pbtn"
                    aria-haspopup="true"
                    aria-expanded="false">

                <span class="sw">
                    <i></i>
                    <i></i>
                    <i></i>
                    <i></i>
                </span>

                <span id="pnombre">
                    Ingeniería
                </span>

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="m6 9 6 6 6-6"/>

                </svg>

            </button>

            <div class="pmenu"
                 id="pmenu"
                 role="menu">

                <small>Paleta de colores</small>

            </div>

        </div>

    </div>

    {{-- TARJETA PRINCIPAL --}}

    <main class="shell {{ $errors->any() ? 'error' : '' }}"
          id="shell">

        {{-- PANEL IZQUIERDO --}}

        <section class="marca">

            <div class="logo-wrap">

                @if ($pzLogoUrl)

                    <img src="{{ $pzLogoUrl }}"
                         alt="{{ $pzNombreSis }}">

                @else

                    <img src="{{ asset(config(
                        'tablar.auth_logo.img.path',
                        'assets/logo.svg'
                    )) }}"
                         alt="{{ $pzNombreSis }}">

                @endif

            </div>

            <div>

                <h2 class="rev d2">
                    {{ $pzNombreSis }}
                </h2>

                <div class="linea"></div>

                <p class="rev d3">
                    Cotiza ventanas de forma rápida,
                    ordenada y con resultados claros.
                </p>

            </div>

            {{-- VENTANA CORREDIZA ANIMADA --}}

            <svg class="ventana rev d4"
                 viewBox="0 0 320 220"
                 aria-hidden="true">

                <defs>

                    <linearGradient id="alu"
                                    x1="0"
                                    y1="0"
                                    x2="1"
                                    y2="1">

                        <stop offset="0"
                              stop-color="#f4f7fb"/>

                        <stop offset=".5"
                              stop-color="#b8c4d2"/>

                        <stop offset="1"
                              stop-color="#e6ebf2"/>

                    </linearGradient>

                    <linearGradient id="vid"
                                    x1="0"
                                    y1="0"
                                    x2="1"
                                    y2="1">

                        <stop offset="0"
                              stop-color="#d6edff"
                              stop-opacity=".6"/>

                        <stop offset="1"
                              stop-color="#7fb8ff"
                              stop-opacity=".25"/>

                    </linearGradient>

                    <linearGradient id="brl"
                                    x1="0"
                                    y1="0"
                                    x2="1"
                                    y2="0">

                        <stop offset="0"
                              stop-color="#fff"
                              stop-opacity="0"/>

                        <stop offset=".5"
                              stop-color="#fff"
                              stop-opacity=".6"/>

                        <stop offset="1"
                              stop-color="#fff"
                              stop-opacity="0"/>

                    </linearGradient>

                    <clipPath id="hueco">

                        <rect x="54"
                              y="54"
                              width="212"
                              height="132"/>

                    </clipPath>

                </defs>

                <g class="cota">

                    <path d="M40 24H280M40 17V31M280 17V31"
                          pathLength="1"/>

                    <text x="160"
                          y="14"
                          text-anchor="middle">
                        1.20 m
                    </text>

                    <path d="M20 40V200M13 40H27M13 200H27"
                          pathLength="1"/>

                    <text x="9"
                          y="120"
                          text-anchor="middle"
                          transform="rotate(-90 9 120)">
                        1.00 m
                    </text>

                </g>

                <rect x="40"
                      y="40"
                      width="240"
                      height="160"
                      rx="7"
                      fill="url(#alu)"
                      stroke="#8795a8"/>

                <g clip-path="url(#hueco)">

                    <rect class="interior"
                          x="54"
                          y="54"
                          width="212"
                          height="132"/>

                    <rect x="54"
                          y="54"
                          width="110"
                          height="132"
                          fill="url(#vid)"/>

                    <path d="M54 186 108 54h32L86 186Z"
                          fill="#fff"
                          opacity=".12"/>

                    <rect x="54"
                          y="54"
                          width="110"
                          height="132"
                          fill="none"
                          stroke="url(#alu)"
                          stroke-width="6"/>

                    <g class="hoja">

                        <rect x="158"
                              y="54"
                              width="108"
                              height="132"
                              fill="url(#vid)"
                              stroke="url(#alu)"
                              stroke-width="7"/>

                        <rect x="166"
                              y="108"
                              width="4"
                              height="26"
                              rx="2"
                              fill="#8795a8"/>

                    </g>

                    <rect class="brillo"
                          x="-120"
                          y="40"
                          width="70"
                          height="170"
                          fill="url(#brl)"/>

                    <rect x="54"
                          y="181"
                          width="212"
                          height="5"
                          fill="url(#alu)"/>

                </g>

            </svg>

            <ul class="chips">

                <li class="rev d5">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="5"
                              y="3"
                              width="14"
                              height="18"
                              rx="2"/>

                        <path d="M8 7h8M8 12h2M12 12h2M8 16h2M12 16h2"/>

                    </svg>

                    Cotizaciones rápidas

                </li>

                <li class="rev d6">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 17 17 3l4 4L7 21z"/>

                        <path d="m7 13 2 2m2-6 2 2m2-6 2 2"/>

                    </svg>

                    Cortes de perfiles y vidrios

                </li>

                <li class="rev d7">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/>

                        <path d="M14 3v5h5M9 13h6M9 17h6"/>

                    </svg>

                    Informes en PDF

                </li>

            </ul>

        </section>

        {{-- PANEL DERECHO DEL LOGIN --}}

        <section class="panel">

            <h1 class="rev d1">
                Iniciar sesión
            </h1>

            <p class="sub rev d2" id="saludo">
                Selecciona tu rol e ingresa tus datos.
            </p>

            {{-- MENSAJE CORRECTO --}}

            @if (session('status'))

                <div class="alerta ok" role="status">

                    {{ session('status') }}

                </div>

            @endif

            {{-- MENSAJES DE ERROR --}}

            @if ($errors->any())

                <div class="alerta error" role="alert">

                    {{ $errors->first() }}

                </div>

            @endif

            {{-- FORMULARIO DE INICIO DE SESION --}}

            <form method="POST"
                  action="{{ route('login.enviar') }}"
                  id="formLogin">

                @csrf

                {{-- NUEVO MENU DESPLEGABLE DE ROLES --}}

                <div class="campo rev d3">

                    <label for="rol">
                        Tipo de usuario
                    </label>

                    <div class="entrada">

                        <svg class="ico"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="12" cy="8" r="4"/>

                            <path d="M4 21v-2a7 7 0 0 1 7-7h2a7 7 0 0 1 7 7v2"/>

                        </svg>

                        <select id="rol"
                                name="rol"
                                required
                                @if(!old('rol')) autofocus @endif>

                            <option value=""
                                    disabled
                                    @selected(!in_array(
                                        old('rol'),
                                        \App\Services\ApiService::superadminDisponible()
                                            ? ['superadministrador', 'administrador', 'cliente']
                                            : ['administrador', 'cliente'],
                                        true
                                    ))>

                                Seleccione su tipo de usuario

                            </option>

                            @if(\App\Services\ApiService::superadminDisponible())

                                <option value="superadministrador"
                                        @selected(old('rol') === 'superadministrador')>

                                    Superadministrador

                                </option>

                            @endif

                            <option value="administrador"
                                    @selected(
                                        old('rol') === 'administrador'
                                    )>

                                Administrador

                            </option>

                            <option value="cliente"
                                    @selected(
                                        old('rol') === 'cliente'
                                    )>

                                Cliente

                            </option>

                        </select>

                        <span class="barra"></span>

                    </div>

                </div>

                {{-- CORREO ELECTRONICO --}}

                <div class="campo rev d3">

                    <label for="email">
                        Correo electrónico
                    </label>

                    <div class="entrada">

                        <svg class="ico"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="3"
                                  y="5"
                                  width="18"
                                  height="14"
                                  rx="2.5"/>

                            <path d="m4 7 8 6 8-6"/>

                        </svg>

                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               placeholder="correo@ejemplo.com">

                        <span class="barra"></span>

                    </div>

                </div>

                {{-- CONTRASENA --}}

                <div class="campo rev d4">

                    <label for="password">
                        Contraseña
                    </label>

                    <div class="entrada">

                        <svg class="ico"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="4"
                                  y="10.5"
                                  width="16"
                                  height="10"
                                  rx="2.5"/>

                            <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>

                        </svg>

                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••">

                        <button type="button"
                                class="ojo"
                                id="verClave"
                                aria-label="Mostrar contraseña"
                                aria-pressed="false">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>

                                <circle cx="12" cy="12" r="3"/>

                                <path class="tachado"
                                      d="M4 4l16 16"/>

                            </svg>

                        </button>

                        <span class="barra"></span>

                    </div>

                    <div class="caps"
                         id="caps"
                         hidden>

                        <svg width="14"
                             height="14"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.4"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 3 3 14h5v4h8v-4h5z"/>

                        </svg>

                        Bloq Mayús está activado

                    </div>

                </div>

                {{-- INFORMACION DE ACCESO --}}

                <div class="fila rev d5">

                    <span class="check">

                        Acceso seguro al sistema LUDENO

                    </span>

                    @if (Route::has('password.request'))

                        <a href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>

                    @endif

                </div>

                {{-- BOTON DE INICIO DE SESION --}}

                <div class="rev d6">

                    <button type="submit"
                            class="btn"
                            id="btnEntrar">

                        <span class="txt">

                            Entrar

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.4"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M5 12h14M13 6l6 6-6 6"/>

                            </svg>

                        </span>

                        <span class="spin">
                            <i></i>
                        </span>

                    </button>

                </div>

            </form>

            <div class="pie rev d7">

                © {{ date('Y') }} {{ $pzNombreSis }}

            </div>

        </section>

    </main>

    {{-- JAVASCRIPT DEL LOGIN --}}

    <script>

    (function () {

        var root = document.documentElement;

        var NS = 'http://www.w3.org/2000/svg';

        /* UTILIDADES SVG */

        function rnd(s) {

            return function () {

                s |= 0;

                s = s + 0x6D2B79F5 | 0;

                var t = Math.imul(
                    s ^ s >>> 15,
                    1 | s
                );

                t = t + Math.imul(
                    t ^ t >>> 7,
                    61 | t
                ) ^ t;

                return (
                    (t ^ t >>> 14) >>> 0
                ) / 4294967296;

            };

        }

        function el(n, a, p) {

            var e = document.createElementNS(NS, n);

            for (var k in a) {

                e.setAttribute(k, a[k]);

            }

            if (p) {

                p.appendChild(e);

            }

            return e;

        }

        /* EDIFICIOS */

        function edificio(svg, x, w, h, r, lit, ventanas) {

            var y = 420 - h;

            el('rect', {
                'class': 'b',
                x: x,
                y: y,
                width: w,
                height: h
            }, svg);

            if (r() < .3) {

                el('rect', {
                    'class': 'b',
                    x: x + w / 2 - 2,
                    y: y - 12 - r() * 16,
                    width: 4,
                    height: 40
                }, svg);

            }

            if (!ventanas) return;

            var cols = Math.floor((w - 10) / 14),
                rows = Math.floor((h - 14) / 18),
                d = '',
                i,
                j;

            var off = (w - cols * 14) / 2;

            for (j = 0; j < rows; j++) {

                for (i = 0; i < cols; i++) {

                    var wx = x + off + i * 14 + 4;

                    var wy = y + 10 + j * 18;

                    if (lit && r() < lit) {

                        var q = el('rect', {
                            'class': 'lit',
                            x: wx,
                            y: wy,
                            width: 6,
                            height: 9
                        }, svg);

                        q.style.animationDelay =
                            '-' + (r() * 8).toFixed(1) + 's';

                        q.style.animationDuration =
                            (4 + r() * 8).toFixed(1) + 's';

                    } else {

                        d += 'M' + wx + ' ' + wy + 'h6v9h-6z';

                    }

                }

            }

            el('path', {
                'class': 'v',
                d: d
            }, svg);

        }

        /* CIUDAD */

        function ciudad(
            svg,
            seed,
            wmin,
            wmax,
            hmin,
            hmax,
            lit,
            ventanas,
            saltar
        ) {

            var r = rnd(seed),
                x = -30,
                i,
                bloqueado;

            while (x < 1640) {

                var w = wmin + r() * (wmax - wmin);

                var h = hmin + r() * (hmax - hmin);

                bloqueado = false;

                for (
                    i = 0;
                    saltar && i < saltar.length;
                    i++
                ) {

                    if (
                        x + w > saltar[i][0]
                        && x < saltar[i][1]
                    ) {

                        x = saltar[i][1];

                        bloqueado = true;

                        break;

                    }

                }

                if (bloqueado) continue;

                edificio(
                    svg,
                    x,
                    w,
                    h,
                    r,
                    lit,
                    ventanas
                );

                x += w + r() * 6;

            }

        }

        /* ANDAMIOS */

        function andamio(svg, x, w, y, h) {

            var d = '',
                i,
                j;

            for (i = 0; i <= h; i += 26) {

                d += 'M' + x
                    + ' ' + (y + i)
                    + 'H' + (x + w);

            }

            for (i = 0; i <= w; i += 26) {

                d += 'M' + (x + i)
                    + ' ' + y
                    + 'V' + (y + h);

            }

            for (j = 0; j < h; j += 26) {

                for (i = 0; i < w; i += 52) {

                    d += 'M' + (x + i)
                        + ' ' + (y + j + 26)
                        + 'L' + (x + i + 26)
                        + ' ' + (y + j);

                }

            }

            el('path', {
                'class': 'and',
                d: d
            }, svg);

        }

        /* GRUA ANIMADA */

        function grua(svg) {

            var cx = 1330,
                base = 210,
                top = 40,
                y,
                x,
                d;

            var g = el('g', {
                'class': 'grua'
            }, svg);

            d = 'M' + (cx - 6)
                + ' ' + base
                + 'V' + top
                + 'M' + (cx + 6)
                + ' ' + base
                + 'V' + top
                + 'M' + cx
                + ' ' + top
                + 'V' + (top - 34);

            for (
                y = base;
                y > top + 14;
                y -= 14
            ) {

                d += 'M' + (cx - 6)
                    + ' ' + y
                    + 'L' + (cx + 6)
                    + ' ' + (y - 14)
                    + 'M' + (cx + 6)
                    + ' ' + y
                    + 'L' + (cx - 6)
                    + ' ' + (y - 14);

            }

            el('path', {
                d: d
            }, g);

            el('circle', {
                'class': 'aviso',
                cx: cx,
                cy: top - 37,
                r: 3
            }, g);

            var jib = el('g', {
                'class': 'jib'
            }, g);

            d = 'M' + (cx - 70)
                + ' ' + top
                + 'H' + (cx + 230)
                + 'M' + (cx - 70)
                + ' ' + (top + 10)
                + 'H' + (cx + 230);

            for (
                x = cx - 70;
                x < cx + 230;
                x += 20
            ) {

                d += 'M' + x
                    + ' ' + (top + 10)
                    + 'L' + (x + 10)
                    + ' ' + top
                    + 'L' + (x + 20)
                    + ' ' + (top + 10);

            }

            d += 'M' + cx
                + ' ' + (top - 34)
                + 'L' + (cx + 200)
                + ' ' + top
                + 'M' + cx
                + ' ' + (top - 34)
                + 'L' + (cx - 70)
                + ' ' + top;

            el('path', {
                d: d
            }, jib);

            el('rect', {
                'class': 'peso',
                x: cx - 70,
                y: top + 10,
                width: 30,
                height: 20
            }, jib);

            var t = el('g', {
                'class': 'troley'
            }, jib);

            el('rect', {
                x: cx + 150,
                y: top + 10,
                width: 10,
                height: 6,
                fill: 'currentColor'
            }, t);

            el('line', {
                'class': 'cable',
                x1: cx + 155,
                y1: top + 16,
                x2: cx + 155,
                y2: top + 66
            }, t);

            var c = el('g', {
                'class': 'carga'
            }, t);

            el('path', {
                d: 'M' + (cx + 155)
                    + ' ' + (top + 66)
                    + 'L' + (cx + 143)
                    + ' ' + (top + 76)
                    + 'M' + (cx + 155)
                    + ' ' + (top + 66)
                    + 'L' + (cx + 167)
                    + ' ' + (top + 76)
            }, c);

            el('rect', {
                x: cx + 143,
                y: top + 76,
                width: 24,
                height: 17
            }, c);

        }

        /* CONSTRUIR LA CIUDAD */

        var c1 = document.getElementById('c1');

        var c2 = document.getElementById('c2');

        var c3 = document.getElementById('c3');

        ciudad(
            c1, 11, 40, 95, 90, 210, 0, false
        );

        ciudad(
            c2, 22, 50, 110, 110, 250, .16, true,
            [[190, 340], [1260, 1400]]
        );

        var r2 = rnd(5);

        edificio(
            c2, 200, 130, 150, r2, .18, true
        );

        andamio(
            c2, 200, 130, 166, 104
        );

        edificio(
            c2, 1270, 120, 210, r2, .2, true
        );

        grua(c2);

        ciudad(
            c3, 33, 60, 140, 45, 120, .12, true
        );

        /* PARTICULAS Y MOVIMIENTO */

        var reduce = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (!reduce) {

            var polvo = document.getElementById('polvo');

            var i;

            for (i = 0; i < 16; i++) {

                var p = document.createElement('i');

                var s = 3 + Math.random() * 7;

                p.style.cssText =
                    'width:' + s + 'px;'
                    + 'height:' + s + 'px;'
                    + 'left:' + (Math.random() * 100) + '%;'
                    + 'animation-duration:' + (11 + Math.random() * 14) + 's;'
                    + 'animation-delay:-' + (Math.random() * 20) + 's';

                polvo.appendChild(p);

            }

            var shell = document.getElementById('shell');

            window.addEventListener('mousemove', function (e) {

                root.style.setProperty(
                    '--px',
                    (
                        (e.clientX / window.innerWidth) * 2 - 1
                    ).toFixed(3)
                );

            });

            shell.addEventListener('mousemove', function (e) {

                var b = shell.getBoundingClientRect();

                shell.style.setProperty(
                    '--mx',
                    (e.clientX - b.left) + 'px'
                );

                shell.style.setProperty(
                    '--my',
                    (e.clientY - b.top) + 'px'
                );

            });

        }

        /* PALETAS DE COLORES */

        var PAL = {
            ingenieria: 'Ingeniería',
            aluminio: 'Aluminio',
            obra: 'Obra',
            esmeralda: 'Esmeralda',
            burdeos: 'Burdeos',
            medianoche: 'Medianoche'
        };

        var menu = document.getElementById('pmenu');

        var caja = document.getElementById('paleta');

        var pbtn = document.getElementById('pbtn');

        var check =
            '<svg viewBox="0 0 24 24" '
            + 'fill="none" stroke="currentColor" '
            + 'stroke-width="3" stroke-linecap="round" '
            + 'stroke-linejoin="round">'
            + '<path d="m5 12 5 5 9-10"/>'
            + '</svg>';

        var items = [];

        Object.keys(PAL).forEach(function (k) {

            var b = document.createElement('button');

            b.type = 'button';

            b.className = 'pitem';

            b.dataset.p = k;

            b.setAttribute('role', 'menuitemradio');

            b.innerHTML =
                '<span class="sw"><i></i><i></i><i></i><i></i></span>'
                + '<span class="pn">' + PAL[k] + '</span>'
                + check;

            b.addEventListener('click', function () {

                setPal(k);

                cerrar();

            });

            menu.appendChild(b);

            items.push(b);

        });

        function setPal(k) {

            if (!PAL[k]) {

                k = 'ingenieria';

            }

            root.setAttribute('data-paleta', k);

            document.getElementById('pnombre')
                .textContent = PAL[k];

            items.forEach(function (b) {

                var on = b.dataset.p === k;

                b.classList.toggle('on', on);

                b.setAttribute('aria-checked', on);

            });

            try {

                localStorage.setItem(
                    'login-paleta',
                    k
                );

            } catch (e) {}

        }

        function abrir() {

            caja.classList.add('abierto');

            pbtn.setAttribute(
                'aria-expanded',
                'true'
            );

        }

        function cerrar() {

            caja.classList.remove('abierto');

            pbtn.setAttribute(
                'aria-expanded',
                'false'
            );

        }

        pbtn.addEventListener('click', function (e) {

            e.stopPropagation();

            caja.classList.contains('abierto')
                ? cerrar()
                : abrir();

        });

        document.addEventListener('click', function (e) {

            if (!caja.contains(e.target)) {

                cerrar();

            }

        });

        document.addEventListener('keydown', function (e) {

            if (e.key === 'Escape') {

                cerrar();

            }

        });

        setPal(
            root.getAttribute('data-paleta')
        );

        /* CAMBIAR ESTILO DE FONDO */

        var fb = document.querySelectorAll('.seg button');

        function setFondo(f) {

            if (f !== 'plano') {

                f = 'ciudad';

            }

            root.setAttribute('data-fondo', f);

            fb.forEach(function (b) {

                b.classList.toggle(
                    'on',
                    b.dataset.f === f
                );

            });

            try {

                localStorage.setItem(
                    'login-fondo',
                    f
                );

            } catch (e) {}

        }

        fb.forEach(function (b) {

            b.addEventListener('click', function () {

                setFondo(b.dataset.f);

            });

        });

        setFondo(
            root.getAttribute('data-fondo')
        );

        /* SALUDO SEGUN LA HORA */

        var hora = new Date().getHours();

        var saludo = hora < 12
            ? 'Buenos días'
            : (
                hora < 19
                    ? 'Buenas tardes'
                    : 'Buenas noches'
            );

        document.getElementById('saludo').textContent =
            saludo + '. Selecciona tu rol e ingresa tus datos.';

        /* MOSTRAR U OCULTAR CONTRASENA */

        var clave = document.getElementById('password');

        var ver = document.getElementById('verClave');

        var caps = document.getElementById('caps');

        ver.addEventListener('click', function () {

            var oculto = clave.type === 'password';

            clave.type = oculto
                ? 'text'
                : 'password';

            ver.setAttribute(
                'aria-pressed',
                oculto ? 'true' : 'false'
            );

            ver.setAttribute(
                'aria-label',
                oculto
                    ? 'Ocultar contraseña'
                    : 'Mostrar contraseña'
            );

        });

        function revisarCaps(e) {

            caps.hidden = !(
                e.getModifierState
                && e.getModifierState('CapsLock')
            );

        }

        clave.addEventListener(
            'keyup',
            revisarCaps
        );

        clave.addEventListener(
            'keydown',
            revisarCaps
        );

        clave.addEventListener('blur', function () {

            caps.hidden = true;

        });

        /* ANIMACION DEL BOTON ENTRAR */

        var btn = document.getElementById('btnEntrar');

        btn.addEventListener('click', function (e) {

            var r = btn.getBoundingClientRect();

            var s = Math.max(
                r.width,
                r.height
            );

            var span = document.createElement('span');

            span.className = 'ripple';

            span.style.cssText =
                'width:' + s + 'px;'
                + 'height:' + s + 'px;'
                + 'left:' + (e.clientX - r.left - s / 2) + 'px;'
                + 'top:' + (e.clientY - r.top - s / 2) + 'px;';

            btn.appendChild(span);

            setTimeout(function () {

                span.remove();

            }, 600);

        });

        document.getElementById('formLogin')
            .addEventListener('submit', function () {

                btn.classList.add('cargando');

                setTimeout(function () {

                    btn.disabled = true;

                }, 0);

            });

        window.addEventListener('pageshow', function () {

            btn.classList.remove('cargando');

            btn.disabled = false;

        });

    })();

    </script>

</body>

</html>