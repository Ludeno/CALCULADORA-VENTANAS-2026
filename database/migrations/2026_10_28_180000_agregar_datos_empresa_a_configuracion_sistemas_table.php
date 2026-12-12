<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracion_sistemas', function (Blueprint $table) {
            $table->string('razon_social')->nullable();
            $table->string('nit', 50)->nullable();
            $table->string('celular', 30)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('logo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('configuracion_sistemas', function (Blueprint $table) {
            $table->dropColumn(['razon_social', 'nit', 'celular', 'ciudad', 'logo']);
        });
    }
};