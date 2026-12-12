
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_sistemas', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_sistema')
                ->default('Calculadora de Ventanas');

            $table->string('nombre_empresa')->nullable();
            $table->text('descripcion')->nullable();

            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();
            $table->string('direccion')->nullable();

            $table->string('color_principal', 7)
                ->default('#2563EB');

            $table->string('color_secundario', 7)
                ->default('#64748B');

            $table->string('tema', 10)
                ->default('claro');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_sistemas');
    }
};
