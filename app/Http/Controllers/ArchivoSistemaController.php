<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionSistema;
use Illuminate\Support\Facades\Storage;

/**
 * Entrega el logo y el favicon guardados en la base de datos.
 * Si hay registros antiguos con archivos en disco, también los entrega.
 */
class ArchivoSistemaController extends Controller
{
    public function __invoke(string $ruta)
    {
        if (in_array($ruta, ['logo', 'favicon'], true)) {
            return $this->desdeBaseDeDatos($ruta);
        }

        abort_unless(preg_match('#^(inicio|logos|favicons)/[A-Za-z0-9._-]+$#', $ruta) === 1, 404);

        $disco = collect(['public', 'uploads'])
            ->map(fn ($nombre) => Storage::disk($nombre))
            ->first(fn ($d) => $d->exists($ruta));

        abort_unless($disco, 404);

        return $disco->response($ruta, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function desdeBaseDeDatos(string $campo)
    {
        $valor = ConfiguracionSistema::first()?->{$campo};

        abort_unless($valor && str_starts_with($valor, 'data:'), 404);

        // data:image/png;base64,XXXX  ->  se separa sin expresiones regulares
        $corte = strpos($valor, ';base64,');
        abort_if($corte === false, 404);

        $mime = substr($valor, 5, $corte - 5);
        abort_unless(preg_match('#^image/[a-z0-9.+-]+$#i', $mime) === 1, 404);

        $binario = base64_decode(substr($valor, $corte + 8), true);
        abort_if($binario === false || $binario === '', 404);

        return response($binario, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}