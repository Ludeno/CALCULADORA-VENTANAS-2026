<?php

namespace App\Support;

/**
 * Genera la escala de 8 tonos del menú lateral (del más oscuro al más claro)
 * a partir de un color base.
 *
 * Con el color original del sistema (#2563BD) devuelve la escala original:
 * el primer tono (#091D3E) es el del botón "Inicio" y los otros siete son
 * exactamente los que ya tenían los botones anteriores. Con cualquier otro color
 * desplaza el tono, la saturación y la luminosidad de esa misma escala para que
 * el botón "Solicitud" (#2563BD en la escala original) sea el color elegido.
 */
class EscalaColores
{
    /** Color del botón "Solicitud" en la escala original. */
    public const COLOR_BASE = '#2563BD';

    private const ORIGINAL = [
        '#091D3E',
        '#102F65',
        '#17418B',
        '#1E52A5',
        '#2563BD',
        '#3178CC',
        '#468ED4',
        '#8AC9ED',
    ];

    private const TEXTO_CLARO = '#FFFFFF';
    private const TEXTO_OSCURO = '#102A43';

    public static function esValido(?string $hex): bool
    {
        return is_string($hex) && preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) === 1;
    }

    /**
     * @return array<int, array{fondo: string, texto: string}>
     */
    public static function menu(?string $base): array
    {
        $base = self::esValido($base) ? strtoupper($base) : self::COLOR_BASE;

        [$hBase, $sBase, $lBase] = self::hexAHsl($base);
        [$hRef, $sRef, $lRef] = self::hexAHsl(self::COLOR_BASE);

        $escala = [];

        foreach (self::ORIGINAL as $original) {
            if ($base === self::COLOR_BASE) {
                $fondo = $original;
            } else {
                [$h, $s, $l] = self::hexAHsl($original);

                $h = fmod($h + ($hBase - $hRef) + 360, 360);
                $s = self::limitar($s * ($sBase / $sRef), 0, 1);
                $l = self::limitar($l + ($lBase - $lRef), 0.10, 0.88);

                $fondo = self::hslAHex($h, $s, $l);
            }

            $escala[] = [
                'fondo' => $fondo,
                'texto' => self::luminancia($fondo) > 0.40 ? self::TEXTO_OSCURO : self::TEXTO_CLARO,
            ];
        }

        return $escala;
    }

    private static function limitar(float $valor, float $min, float $max): float
    {
        return max($min, min($max, $valor));
    }

    private static function hexAHsl(string $hex): array
    {
        $r = hexdec(substr($hex, 1, 2)) / 255;
        $g = hexdec(substr($hex, 3, 2)) / 255;
        $b = hexdec(substr($hex, 5, 2)) / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;

        if ($max === $min) {
            return [0.0, 0.0, $l];
        }

        $d = $max - $min;
        $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);

        if ($max === $r) {
            $h = (($g - $b) / $d) + ($g < $b ? 6 : 0);
        } elseif ($max === $g) {
            $h = (($b - $r) / $d) + 2;
        } else {
            $h = (($r - $g) / $d) + 4;
        }

        return [$h * 60, $s, $l];
    }

    private static function hslAHex(float $h, float $s, float $l): string
    {
        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
        $m = $l - $c / 2;

        [$r, $g, $b] = match (true) {
            $h < 60 => [$c, $x, 0],
            $h < 120 => [$x, $c, 0],
            $h < 180 => [0, $c, $x],
            $h < 240 => [0, $x, $c],
            $h < 300 => [$x, 0, $c],
            default => [$c, 0, $x],
        };

        return sprintf(
            '#%02X%02X%02X',
            (int) round(($r + $m) * 255),
            (int) round(($g + $m) * 255),
            (int) round(($b + $m) * 255)
        );
    }

    private static function luminancia(string $hex): float
    {
        $canal = function (string $par): float {
            $c = hexdec($par) / 255;

            return $c <= 0.03928 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
        };

        return 0.2126 * $canal(substr($hex, 1, 2))
            + 0.7152 * $canal(substr($hex, 3, 2))
            + 0.0722 * $canal(substr($hex, 5, 2));
    }
}