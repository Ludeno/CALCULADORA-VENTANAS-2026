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
        Schema::create('precioestructuras', function (Blueprint $table) {
            $table->id('id_precio_estructura');
            $table->string('estructura');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('porcentaje_descuento_para_lineas_20', 10, 2);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('precioestructuras');
    }
};
