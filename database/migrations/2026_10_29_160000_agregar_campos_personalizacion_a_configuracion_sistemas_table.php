<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $tabla = 'configuracion_sistemas';

    /**
     * Columnas de la primera versión de la pantalla. Se agregan solo si todavía no existen.
     */
    private function columnasPrevias(): array
    {
        return [
            'razon_social' => fn (Blueprint $t) => $t->string('razon_social')->nullable(),
            'nit' => fn (Blueprint $t) => $t->string('nit', 50)->nullable(),
            'celular' => fn (Blueprint $t) => $t->string('celular', 30)->nullable(),
            'ciudad' => fn (Blueprint $t) => $t->string('ciudad', 100)->nullable(),
            'logo' => fn (Blueprint $t) => $t->string('logo')->nullable(),
        ];
    }

    /**
     * Columnas nuevas de esta versión.
     */
    private function columnasNuevas(): array
    {
        return [
            'tipo_empresa' => fn (Blueprint $t) => $t->string('tipo_empresa', 100)->nullable(),
            'favicon' => fn (Blueprint $t) => $t->string('favicon')->nullable(),
            'eslogan' => fn (Blueprint $t) => $t->string('eslogan')->nullable(),
            'color_acento' => fn (Blueprint $t) => $t->string('color_acento', 7)->default('#EC4899'),
            'color_fondo' => fn (Blueprint $t) => $t->string('color_fondo', 7)->default('#F8FAFC'),
            'pie_pagina' => fn (Blueprint $t) => $t->text('pie_pagina')->nullable(),
            'plantilla_cotizacion' => fn (Blueprint $t) => $t->string('plantilla_cotizacion', 50)->default('clasica'),
        ];
    }

    public function up(): void
    {
        foreach ($this->columnasPrevias() + $this->columnasNuevas() as $columna => $definir) {
            if (! Schema::hasColumn($this->tabla, $columna)) {
                Schema::table($this->tabla, $definir);
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->columnasNuevas()) as $columna) {
            if (Schema::hasColumn($this->tabla, $columna)) {
                Schema::table($this->tabla, fn (Blueprint $t) => $t->dropColumn($columna));
            }
        }
    }
};