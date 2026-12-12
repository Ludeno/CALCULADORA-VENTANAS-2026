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
        Schema::create('preciovidrios', function (Blueprint $table) {
            $table->id("id_precio_vidrio");
            $table->string("tipo_vidrio");
            $table->decimal("precio", 10, 2);
            $table->decimal("dividir_el_precio", 10, 2);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preciovidrios');
    }
};
