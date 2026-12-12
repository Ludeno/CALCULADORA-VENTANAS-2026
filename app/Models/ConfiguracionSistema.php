<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ConfiguracionSistema extends Model
{
    protected $table = 'configuracion_sistemas';

    protected $fillable = [
        'nombre_sistema',
        'nombre_empresa',
        'razon_social',
        'nit',
        'tipo_empresa',
        'descripcion',
        'telefono',
        'celular',
        'correo',
        'direccion',
        'ciudad',
        'logo',
        'favicon',
        'eslogan',
        'color_principal',
        'color_secundario',
        'color_acento',
        'color_fondo',
        'tema',
        'pie_pagina',
        'plantilla_cotizacion',
        'imagenes_inicio',
    ];

    protected $casts = [
        'imagenes_inicio' => 'array',
    ];

    /**
     * Devuelve la configuración actual; si no existe todavía, la crea con valores por defecto.
     */
    public static function actual(): self
    {
        return static::first() ?? static::create([
            'nombre_sistema' => 'Calculadora de Ventanas',
            'color_principal' => '#2563BD',
            'color_secundario' => '#64748B',
            'tema' => 'claro',
        ]);
    }

    /**
     * URL de una imagen guardada en la base de datos (data URI) o, si es un
     * registro antiguo, de un archivo en disco. El "?v=" fuerza al navegador
     * a mostrar la imagen nueva en cuanto se guarda.
     */
    private function urlImagen(string $campo): ?string
    {
        $valor = $this->{$campo};

        if (! $valor) {
            return null;
        }

        if (str_starts_with($valor, 'data:')) {
            return url('archivos-sistema/' . $campo) . '?v=' . ($this->updated_at?->timestamp ?? 1);
        }

        return url('archivos-sistema/' . $valor);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->urlImagen('logo');
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->urlImagen('favicon');
    }

    /**
     * URLs de las imágenes de la pantalla de inicio; si no hay ninguna, la imagen por defecto.
     *
     * @return array<int, string>
     */
    public function getImagenesInicioUrlsAttribute(): array
    {
        $rutas = $this->imagenes_inicio ?? [];

        if (empty($rutas)) {
            return [asset('images/inicio-default.jpg')];
        }

        return array_map(
            fn ($ruta) => str_starts_with($ruta, 'data:') ? $ruta : url('archivos-sistema/' . $ruta),
            $rutas
        );
    }
}