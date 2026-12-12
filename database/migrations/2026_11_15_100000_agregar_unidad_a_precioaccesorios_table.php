<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Unidad en la que se cobra cada accesorio. Se deduce de cómo los calcula el sistema:
     *  - burlet y felpa: el cálculo divide los cm entre 100, o sea que se cobran por METRO.
     *  - silicona: se calcula en cantidad de tubos.
     *  - los demás se cuentan de a uno: PIEZA.
     */
    private static function unidadPara(string $accesorio): string
    {
        $a = mb_strtolower($accesorio);

        if (str_contains($a, 'burlet') || str_contains($a, 'felpa')) {
            return 'METRO';
        }

        if (str_contains($a, 'silicona')) {
            return 'TUBO';
        }

        return 'PIEZA';
    }

    public function up(): void
    {
        if (! Schema::hasColumn('precioaccesorios', 'unidad')) {
            Schema::table('precioaccesorios', function (Blueprint $table) {
                $table->string('unidad', 30)->default('PIEZA')->after('precio_unitario');
            });
        }

        // se completa la unidad de los accesorios que ya existen (incluso los eliminados)
        foreach (DB::table('precioaccesorios')->get(['id_precio_accesorio', 'accesorio']) as $fila) {
            DB::table('precioaccesorios')
                ->where('id_precio_accesorio', $fila->id_precio_accesorio)
                ->update(['unidad' => self::unidadPara((string) $fila->accesorio)]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('precioaccesorios', 'unidad')) {
            Schema::table('precioaccesorios', function (Blueprint $table) {
                $table->dropColumn('unidad');
            });
        }
    }
};