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
        Schema::create('materiaprimas', function (Blueprint $table) {
            $table->id('id_materiaprima');
            $table->foreignId('id_ventana')->constrained('ventanas', 'id_ventana');  // foreign key de ventanas
            $table->foreignId('id_revestimiento')->constrained('revestimientos', 'id_revestimiento'); // foreign key de revestimientos
            $table->foreignId('id_perfil')->constrained('perfilerias', 'id_perfil'); // foreign key de perfilerias
            $table->foreignId('id_accesorio')->constrained('accesorios', 'id_accesorio');  // foreign key de accesorios
            $table->softDeletes();  // elimina en la columna deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiaprimas', function (Blueprint $table) {
            $table->dropSoftDeletes(); // agrega la columna deleted_at
        });
    }
};
