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
        Schema::create('descuentos', function (Blueprint $table) {
            $table->id('id_descuento'); // descuentos l 20 - l 25
            $table->decimal('descuento', 10, 2);
            $table->foreignId('id_material')->constrained('materiales', 'id_material');  // foreign key de materiales
            $table->foreignId('id_unidadmedida')->constrained('unidadmedidas', 'id_unidadmedida');  // foreign key de unidadmedidas
            $table->foreignId('id_linea')->constrained('lineas', 'id_linea');  // foreign key de lineas
            $table->softDeletes();  // Elimina la columna deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descuentos', function (Blueprint $table) {
            $table->dropSoftDeletes();  // agrega la columna deleted_at
        });
    }
};
