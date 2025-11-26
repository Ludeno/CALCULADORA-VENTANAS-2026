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
        Schema::create('ventanas', function (Blueprint $table) {
            $table->id('id_ventana');
            $table->decimal('alto', 10, 2);
            $table->decimal('ancho', 10, 2);
            $table->integer('cantidad');
            $table->decimal('Area_m2', 10, 2);
            $table->integer('numero_de_hojas');
            $table->decimal('subtotal', 10, 2);
            $table->foreignId('id_descuento')->constrained('descuentos', 'id_descuento'); // foreign key de descuentos 
            $table->unsignedBigInteger('id_cliente')->nullable(); // llave foreanea a clientes
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
            $table->softDeletes(); // Elimina la columna deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventanas', function (Blueprint $table) {
            $table->dropSoftDeletes(); // agrega la columna deleted_at
        });
    }
};
