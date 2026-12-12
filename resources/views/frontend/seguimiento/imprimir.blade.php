<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Seguimiento de clientes</title>
    <style>
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { font-family: Arial, Helvetica, sans-serif; color: #091d3e; margin: 0; padding: 24px; font-size: 13px; }
        h1 { margin: 0; font-size: 22px; color: #102f65; }
        .sub { color: #475569; margin: 2px 0 14px; }
        .barra { display: flex; gap: 8px; margin-bottom: 16px; }
        .barra button { padding: 9px 18px; border-radius: 8px; border: 1px solid #1e52a5; background: #1e52a5; color: #fff; font-weight: 700; cursor: pointer; font-size: 14px; }
        .barra button.sec { background: #fff; color: #1e52a5; }
        .res { display: flex; gap: 10px; margin-bottom: 14px; }
        .res div { flex: 1; border: 1px solid #8ac9ed; border-left: 4px solid #2563bd; border-radius: 6px; padding: 6px 10px; }
        .res b { display: block; font-size: 18px; }
        .res span { font-size: 11px; text-transform: uppercase; color: #17418b; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #102f65; color: #fff; text-align: left; padding: 7px 8px; font-size: 12px; text-transform: uppercase; }
        td { border-bottom: 1px solid #d4e6f7; padding: 7px 8px; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f6fafe; }
        .der { text-align: right; }
        .chip { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .urgente { background: #fee2e2; color: #b91c1c; }
        .atencion { background: #fef3c7; color: #b45309; }
        .reciente { background: #dbeafe; color: #1e52a5; }
        .ok { background: #dcfce7; color: #15803d; }
        .pie { margin-top: 12px; color: #64748b; font-size: 11px; }
        .error { background: #fee2e2; color: #b91c1c; padding: 8px 12px; border-radius: 6px; margin-bottom: 12px; }
        tr { page-break-inside: avoid; }
        @page { size: A4; margin: 12mm; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="barra no-print">
        <button type="button" onclick="window.print()">Imprimir</button>
        <button type="button" class="sec" onclick="window.close()">Cerrar</button>
    </div>

    <h1>Seguimiento de clientes</h1>
    <div class="sub">
        CALCULADORA L20 - L25 · Generado el {{ $generado }}
        · Filtro: {{ ucfirst($estado) }}@if ($buscar !== '') · Búsqueda: "{{ $buscar }}"@endif
    </div>

    @if ($error)
        <div class="error">{{ $error }}</div>
    @endif

    <div class="res">
        <div><span>Todos</span><b>{{ $total }}</b></div>
        <div><span>Pendientes</span><b>{{ $n_pendientes }}</b></div>
        <div><span>Urgentes</span><b>{{ $n_urgentes }}</b></div>
        <div><span>Contactados</span><b>{{ $n_contactados }}</b></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Cliente</th>
                <th>Celular</th>
                <th>Cotizada</th>
                <th class="der">Total Bs</th>
                <th>Prioridad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $f)
                <tr>
                    <td><b>{{ $f['id'] }}</b></td>
                    <td>{{ $f['cliente'] }}</td>
                    <td>{{ $f['celular'] ?: '-' }}</td>
                    <td>{{ $f['fecha_texto'] }}<br><small>{{ $f['dias_texto'] }}</small></td>
                    <td class="der">{{ number_format($f['total'], 2, ',', '.') }}</td>
                    <td>
                        @if ($f['nivel'] === 'ok')
                            -
                        @else
                            <span class="chip {{ $f['nivel'] }}">{{ ucfirst($f['nivel'] === 'atencion' ? 'Atención' : $f['nivel']) }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($f['contactado'])
                            <span class="chip ok">Contactado</span>
                            @if ($f['contactado_texto'])<br><small>{{ $f['contactado_texto'] }}</small>@endif
                        @else
                            <span class="chip atencion">Pendiente</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;padding:20px">No hay clientes para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pie">{{ count($filas) }} {{ count($filas) === 1 ? 'registro' : 'registros' }}.</div>

    <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
</body>
</html>