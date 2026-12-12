<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('configuracion_sistemas', 'imagenes_inicio')) {
            DB::statement('ALTER TABLE configuracion_sistemas MODIFY imagenes_inicio LONGTEXT NULL');
        }
    }

    public function down(): void
    {
        // No se revierte: reducir la columna podría cortar imágenes guardadas.
    }
};