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
        Schema::create('unidadmedidas', function (Blueprint $table) {
            $table->id('id_unidadmedida');
            $table->string('unidad_medida');
            $table->softDeletes(); // Elimina la columna deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unidadmedidas', function (Blueprint $table) {
            $table->dropSoftDeletes();  // vuelve a agragar la columna de deleted_at
        });
    }
};
