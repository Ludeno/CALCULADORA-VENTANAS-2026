<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracion_sistemas', function (Blueprint $table) {
            $table->longText('logo')->nullable()->change();
            $table->longText('favicon')->nullable()->change();
            $table->longText('imagenes_inicio')->nullable()->change();
        });
    }

    public function down(): void
    {
        // No se revierte: las imágenes guardadas no cabrían en una columna más corta.
    }
};