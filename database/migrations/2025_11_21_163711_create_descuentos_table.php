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
            $table->string('tipo_de_descuento');
            $table->decimal('riel_superior', 10, 2);
            $table->decimal('riel_inferior', 10, 2);
            $table->decimal('jamba', 10, 2);
            $table->decimal('parante', 10, 2);
            $table->decimal('gancho', 10, 2);
            $table->decimal('zocalo', 10, 2);
            $table->decimal('union_de_hoja', 10, 2);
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
