@php
    try {
        $pzCfg = \App\Models\ConfiguracionSistema::first();
    } catch (\Throwable $e) {
        $pzCfg = null;
    }
    $pzLogoUrl = $pzCfg?->logo_url;
    $pzNombreSis = $pzCfg?->nombre_sistema ?: config('tablar.title', 'Tablar');
@endphp
<!DOCTYPE html>
<html lang="es" data-theme="azul">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · {{ $pzNombreSis }}</title>
    <script>
        try { var t = localStorage.getItem('login-theme'); if (t) document.documentElement.setAttribute('data-theme', t); } catch (e) {}
    </script>
    <style>
        @property --c1 { syntax: '<color>'; inherits: true; initial-value: #0b3d91; }
        @property --c2 { syntax: '<color>'; inherits: true; initial-value: #1565d8; }
        @property --c3 { syntax: '<color>'; inherits: true; initial-value: #00a8e8; }
        @property --c4 { syntax: '<color>'; inherits: true; initial-value: #5b3cc4; }

        :root {
            --c1: #0b3d91; --c2: #1565d8; --c3: #00a8e8; --c4: #5b3cc4;
            --card: #ffffff; --text: #0f172a; --muted: #64748b; --line: #d7deea; --input: #ffffff;
            transition: --c1 .9s, --c2 .9s, --c3 .9s, --c4 .9s;
        }
        [data-theme="verde"]   { --c1: #064e3b; --c2: #059669; --c3: #34d399; --c4: #0e7490; }
        [data-theme="violeta"] { --c1: #3b0764; --c2: #7c3aed; --c3: #c026d3; --c4: #2563eb; }
        [data-theme="naranja"] { --c1: #7c2d12; --c2: #ea580c; --c3: #f59e0b; --c4: #be123c; }
        [data-theme="oscuro"]  {
            --c1: #0b1020; --c2: #1e293b; --c3: #1d4ed8; --c4: #334155;
            --card: #111827; --text: #e5e7eb; --muted: #9ca3af; --line: #374151; --input: #0b1220;
        }

        * { box-sizing: border-box; margin: 0; }
        html, body { height: 100%; }
        body {
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            color: var(--text);
            background: linear-gradient(120deg, var(--c1), var(--c2), var(--c3), var(--c4), var(--c1));
            background-size: 400% 400%;
            animation: fondo 22s ease-in-out infinite;
            display: grid; place-items: center;
            padding: 24px; overflow-x: hidden; position: relative;
        }
        @keyframes fondo { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }

        .orb { position: fixed; border-radius: 50%; filter: blur(70px); opacity: .45; pointer-events: none; }
        .orb.o1 { width: 420px; height: 420px; background: var(--c3); top: -120px; left: -100px; animation: flota1 18s ease-in-out infinite; }
        .orb.o2 { width: 360px; height: 360px; background: var(--c4); bottom: -120px; right: -80px; animation: flota2 22s ease-in-out infinite; }
        .orb.o3 { width: 260px; height: 260px; background: var(--c2); top: 40%; left: 55%; animation: flota3 26s ease-in-out infinite; }
        @keyframes flota1 { 50% { transform: translate(140px, 90px) scale(1.15); } }
        @keyframes flota2 { 50% { transform: translate(-160px, -70px) scale(1.2); } }
        @keyframes flota3 { 50% { transform: translate(-120px, 80px) scale(.85); } }

        .temas {
            position: fixed; top: 16px; right: 16px; z-index: 5;
            display: flex; gap: 8px; padding: 8px 10px; border-radius: 999px;
            background: rgba(255,255,255,.18); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.35);
        }
        .temas button {
            width: 26px; height: 26px; border-radius: 50%; cursor: pointer;
            border: 2px solid rgba(255,255,255,.8); transition: transform .2s, box-shadow .2s;
        }
        .temas button:hover { transform: scale(1.15); }
        .temas button.activo { box-shadow: 0 0 0 3px #fff; }
        .temas [data-t="azul"]    { background: linear-gradient(135deg, #1565d8, #00a8e8); }
        .temas [data-t="verde"]   { background: linear-gradient(135deg, #059669, #34d399); }
        .temas [data-t="violeta"] { background: linear-gradient(135deg, #7c3aed, #c026d3); }
        .temas [data-t="naranja"] { background: linear-gradient(135deg, #ea580c, #f59e0b); }
        .temas [data-t="oscuro"]  { background: linear-gradient(135deg, #0f172a, #334155); }

        .shell {
            position: relative; z-index: 2; width: 100%; max-width: 960px;
            display: grid; grid-template-columns: 1.05fr 1fr;
            border-radius: 26px; overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,.35);
            animation: entra .7s cubic-bezier(.2,.8,.2,1) both;
        }
        @keyframes entra { from { opacity: 0; transform: translateY(24px) scale(.98); } }

        .marca {
            padding: 48px 40px; color: #fff; display: flex; flex-direction: column;
            justify-content: center; gap: 22px;
            background: linear-gradient(160deg, rgba(255,255,255,.22), rgba(255,255,255,.06));
            backdrop-filter: blur(14px);
        }
        .logo-wrap {
            background: #fff; border-radius: 16px; padding: 14px 20px;
            display: inline-flex; align-self: flex-start; box-shadow: 0 10px 30px rgba(0,0,0,.2);
        }
        .logo-wrap img { max-height: 56px; max-width: 220px; width: auto; height: auto; display: block; }
        .marca h2 { font-size: 1.9rem; line-height: 1.15; font-weight: 700; letter-spacing: -.3px; }
        .marca p { font-size: 1.02rem; line-height: 1.5; opacity: .92; max-width: 34ch; }
        .marca .linea { width: 56px; height: 4px; border-radius: 4px; background: #fff; opacity: .85; }

        .panel {
            background: var(--card); padding: 48px 42px;
            display: flex; flex-direction: column; justify-content: center;
            transition: background .4s, color .4s;
        }
        .panel h1 { font-size: 1.7rem; font-weight: 700; letter-spacing: -.3px; }
        .panel .sub { color: var(--muted); margin: 6px 0 26px; font-size: .98rem; }

        .campo { margin-bottom: 18px; }
        .campo label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 7px; }
        .entrada { position: relative; }
        .entrada svg.ico { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--muted); pointer-events: none; }
        .entrada input {
            width: 100%; height: 50px; padding: 0 46px 0 44px; font: inherit; font-size: 1rem;
            color: var(--text); background: var(--input);
            border: 1.5px solid var(--line); border-radius: 12px; outline: none;
            transition: border-color .2s, box-shadow .2s, background .4s, color .4s;
        }
        .entrada input:focus {
            border-color: var(--c2);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--c2) 24%, transparent);
        }
        .ojo {
            position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
            width: 38px; height: 38px; border: 0; background: transparent; color: var(--muted);
            border-radius: 10px; cursor: pointer; display: grid; place-items: center;
        }
        .ojo:hover { color: var(--text); }
        .ojo svg { width: 20px; height: 20px; }

        .fila { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 4px 0 22px; font-size: .92rem; flex-wrap: wrap; }
        .fila label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .fila input[type=checkbox] { width: 17px; height: 17px; accent-color: var(--c2); }
        .fila a { color: var(--c2); font-weight: 600; text-decoration: none; }
        .fila a:hover { text-decoration: underline; }

        .btn {
            width: 100%; height: 52px; border: 0; border-radius: 12px; cursor: pointer;
            font: inherit; font-size: 1.05rem; font-weight: 700; color: #fff;
            background: linear-gradient(135deg, var(--c2), var(--c1));
            box-shadow: 0 10px 24px color-mix(in srgb, var(--c2) 40%, transparent);
            transition: transform .15s, box-shadow .2s, filter .2s;
        }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.08); }
        .btn:active { transform: translateY(0); }
        .btn[disabled] { opacity: .75; cursor: wait; transform: none; }

        .alerta { padding: 12px 14px; border-radius: 12px; font-size: .93rem; margin-bottom: 18px; }
        .alerta.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alerta.ok { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

        .pie { margin-top: 24px; text-align: center; font-size: .82rem; color: var(--muted); }

        @media (max-width: 820px) {
            .shell { grid-template-columns: 1fr; max-width: 460px; }
            .marca { padding: 26px 28px; gap: 12px; }
            .marca h2 { font-size: 1.35rem; }
            .marca p, .marca .linea { display: none; }
            .panel { padding: 30px 26px 26px; }
            .temas { top: 10px; right: 10px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body, .orb, .shell { animation: none; }
        }
    </style>
</head>
<body>
    <div class="orb o1"></div>
    <div class="orb o2"></div>
    <div class="orb o3"></div>

    <div class="temas" role="group" aria-label="Color del sistema">
        <button type="button" data-t="azul" title="Azul" aria-label="Tema azul"></button>
        <button type="button" data-t="verde" title="Verde" aria-label="Tema verde"></button>
        <button type="button" data-t="violeta" title="Violeta" aria-label="Tema violeta"></button>
        <button type="button" data-t="naranja" title="Naranja" aria-label="Tema naranja"></button>
        <button type="button" data-t="oscuro" title="Oscuro" aria-label="Tema oscuro"></button>
    </div>

    <main class="shell">
        <section class="marca">
            <div class="logo-wrap">
                @if ($pzLogoUrl)
                    <img src="{{ $pzLogoUrl }}" alt="{{ $pzNombreSis }}">
                @else
                    <img src="{{ asset(config('tablar.auth_logo.img.path', 'assets/logo.svg')) }}" alt="{{ $pzNombreSis }}">
                @endif
            </div>
            <h2>{{ $pzNombreSis }}</h2>
            <div class="linea"></div>
            <p>Cotiza ventanas de forma rápida, ordenada y con resultados claros.</p>
        </section>

        <section class="panel">
            <h1>Iniciar sesión</h1>
            <p class="sub">Ingresa tus datos para continuar.</p>

            @if (session('status'))
                <div class="alerta ok" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alerta error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="formLogin" novalidate>
                @csrf

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <div class="entrada">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="correo@ejemplo.com">
                    </div>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <div class="entrada">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10.5" width="16" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/></svg>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                        <button type="button" class="ojo" id="verClave" aria-label="Mostrar contraseña" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="fila">
                    <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Recordarme</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                    @endif
                </div>

                <button type="submit" class="btn" id="btnEntrar">Entrar</button>
            </form>

            <div class="pie">© {{ date('Y') }} {{ $pzNombreSis }}</div>
        </section>
    </main>

    <script>
        (function () {
            var root = document.documentElement;
            var botones = document.querySelectorAll('.temas button');

            function marcar(t) {
                botones.forEach(function (b) { b.classList.toggle('activo', b.dataset.t === t); });
            }
            marcar(root.getAttribute('data-theme') || 'azul');

            botones.forEach(function (b) {
                b.addEventListener('click', function () {
                    root.setAttribute('data-theme', b.dataset.t);
                    marcar(b.dataset.t);
                    try { localStorage.setItem('login-theme', b.dataset.t); } catch (e) {}
                });
            });

            var clave = document.getElementById('password');
            var ver = document.getElementById('verClave');
            ver.addEventListener('click', function () {
                var oculto = clave.type === 'password';
                clave.type = oculto ? 'text' : 'password';
                ver.setAttribute('aria-pressed', oculto ? 'true' : 'false');
                ver.setAttribute('aria-label', oculto ? 'Ocultar contraseña' : 'Mostrar contraseña');
            });

            document.getElementById('formLogin').addEventListener('submit', function () {
                var b = document.getElementById('btnEntrar');
                b.disabled = true;
                b.textContent = 'Ingresando...';
            });
        })();
    </script>
</body>
</html>