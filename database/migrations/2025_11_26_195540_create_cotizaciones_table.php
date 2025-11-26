<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id('id_cotizacion');
            $table->decimal('longitud_calculada_cm', 10, 2);
            $table->decimal('perfil_aluminio_cm');
            $table->foreignId('id_ventana')->constrained('ventanas', 'id_ventana');  // foreign key de ventanas
            $table->softDeletes();  // eliminacion logica
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizaciones', function (Blueprint $table) {
            $table->dropSoftDeletes(); // agrega la columna deleted_at
        });
    }
};
