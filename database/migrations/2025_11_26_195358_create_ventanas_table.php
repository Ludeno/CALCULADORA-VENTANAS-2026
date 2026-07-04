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
            $table->integer('id_user');
            $table->foreignId('id_linea')->constrained('lineas', 'id_linea'); // foreign key de lineas 
            $table->unsignedBigInteger('id_cliente')->nullable(); // llave foreanea a clientes
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
            $table->foreignId('id_revestimiento')->constrained('revestimientos', 'id_revestimiento'); // foreign key de lineas 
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
