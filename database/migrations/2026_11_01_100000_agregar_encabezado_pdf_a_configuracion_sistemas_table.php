<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('configuracion_sistemas', 'encabezado_pdf')) {
            Schema::table('configuracion_sistemas', function (Blueprint $table) {
                $table->string('encabezado_pdf')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('configuracion_sistemas', 'encabezado_pdf')) {
            Schema::table('configuracion_sistemas', function (Blueprint $table) {
                $table->dropColumn('encabezado_pdf');
            });
        }
    }
};