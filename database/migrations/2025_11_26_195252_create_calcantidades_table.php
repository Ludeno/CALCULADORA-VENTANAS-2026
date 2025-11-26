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
        Schema::create('calcantidades', function (Blueprint $table) {
            $table->id('id_calcantidad');
            $table->integer('cantidad');
            $table->foreignId('id_material')->constrained('materiales', 'id_material');  // foreign key de materiales
            $table->foreignId('id_unidadmedida')->constrained('unidadmedidas', 'id_unidadmedida');  // foreign key de unidadmedidas
            $table->softDeletes();  // eliminacion logica
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calcantidades', function (Blueprint $table) {
            $table->dropSoftDeletes();  // eliminacion logica
        });
    }
};
