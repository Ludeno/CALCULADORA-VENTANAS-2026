<?php

namespace Database\Seeders;

use App\Models\Accesorio;
use App\Models\Calcantidade;
use App\Models\Descuento;
use App\Models\Descuentosvidrio;
use App\Models\Linea;
use App\Models\Materiale;
use App\Models\Perfileria;
use App\Models\Revestimiento;
use App\Models\Unidadmedida;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'developer',
            'email' => 'dev@ludeno.com',
            'password' => bcrypt('79123133dev'),
        ]);

        // CARGAMOS UNIDADES DE MEDIDA POR DEFECTO EN LA TABLA unidadmedidas
        $BARRA = Unidadmedida::create(['unidad_medida' => 'Barra/6mts.']);
        $Mts = Unidadmedida::create(['unidad_medida' => 'Mts.']);
        $PIEZA = Unidadmedida::create(['unidad_medida' => 'PIEZA']);
        $CARTUCHO = Unidadmedida::create(['unidad_medida' => 'CARTUCHO']);
        $LAMINA = Unidadmedida::create(['unidad_medida' => 'LAMINA 4mm']);
        $CM = Unidadmedida::create(['unidad_medida' => 'cm']);

        // CARGAMOS LAS LINEAS POR DEFECTO
        $linea_20 = Linea::create(['linea' => '20']);
        $linea_25 = Linea::create(['linea' => '25']);

        // CARGAMOS DATOS DE MATERIALES
        $riel_superior = Materiale::create(['material' => 'Riel Superior']);
        $riel_inferior = Materiale::create(['material' => 'Riel Inferior']);
        $jamba = Materiale::create(['material' => 'Jamba']);
        $parante = Materiale::create(['material' => 'Parante']);
        $gancho = Materiale::create(['material' => 'Gancho']);
        $zocalo = Materiale::create(['material' => 'Zocalo']);
        $union_de_hoja = Materiale::create(['material' => 'Union de Hoja']);
        // vidrio
        $alto_vidrio = Materiale::create(['material' => 'Alto Vidrio']);
        $ancho_vidrio = Materiale::create(['material' => 'Ancho Vidrio']);

        // seeder para poner datos a las tablas de revestimiento, Accesorios, Perfilerias, descuentos y calcantidades
        // === PERFILERIA ===
        $perfileria = [
            [
                'perfileria' => 'Riel Superior',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Riel Inferior',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Jamba',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Parante',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Gancho',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Zocalo',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 175.00,
            ],
            [
                'perfileria' => 'Union de Hoja',
                'id_unidadmedida' => $BARRA->id_unidadmedida,
                'precio_unitario' => 140.00,
            ]
        ];
        foreach ($perfileria as $per) {
            Perfileria::create($per);
        }

        // === ACCESORIOS ===
        $accesorios = [
            [
                'accesorio' => 'Burlet',
                'id_unidadmedida' => $Mts->id_unidadmedida,
                'precio_unitario' => 3.50,
            ],
            [
                'accesorio' => 'Felpa',
                'id_unidadmedida' => $Mts->id_unidadmedida,
                'precio_unitario' => 3.00,
            ],
            [
                'accesorio' => 'Rodamientos',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 3.00,
            ],
            [
                'accesorio' => 'Pico de Loro',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 7.00,
            ],
            [
                'accesorio' => 'Silicona',
                'id_unidadmedida' => $CARTUCHO->id_unidadmedida,
                'precio_unitario' => 2.10,
            ],
            [
                'accesorio' => 'Tornillos para Jamba',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 0.20,
            ],
            [
                'accesorio' => 'Tornillos para Hoja 6x3/8',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 0.40,
            ],
            [
                'accesorio' => 'Tornillos para Fijar',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 0.08,
            ],
            [
                'accesorio' => 'Tornillos para Enpotre',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 0.50,
            ],
            [
                'accesorio' => 'Ramplus',
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
                'precio_unitario' => 0.15,
            ]
        ];
        foreach ($accesorios as $acc) {
            Accesorio::create($acc);
        }

        // === REVESTIMIENTOS ===
        $revestiemiento = [
            [
                'revestimiento' => 'Vidrio Incoloro',
                'id_unidadmedida' => $LAMINA->id_unidadmedida,
                'precio_unitario' => 550.00,
            ],
            [
                'revestimiento' => 'Vidrio Bronce Normal',
                'id_unidadmedida' => $LAMINA->id_unidadmedida,
                'precio_unitario' => 600.00,
            ],
            [
                'revestimiento' => 'Vidrio Bronce Reflectivo',
                'id_unidadmedida' => $LAMINA->id_unidadmedida,
                'precio_unitario' => 680.00,
            ],
            [
                'revestimiento' => 'Vidrio Gris Normal',
                'id_unidadmedida' => $LAMINA->id_unidadmedida,
                'precio_unitario' => 750.00,
            ],
            [
                'revestimiento' => 'Vidrio Gris Reflectivo',
                'id_unidadmedida' => $LAMINA->id_unidadmedida,
                'precio_unitario' => 850.00,
            ]
        ];
        foreach ($revestiemiento as $rev) {
            Revestimiento::create($rev);
        }

        // === DESCUENTOS LINEA 20 - 25 ===
        $descuento = [
            [ // LINEA 20
                'descuento' => '1.20',
                'id_material' => $riel_superior->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '1.20',
                'id_material' => $riel_inferior->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '0.00',
                'id_material' => $jamba->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '2.50',
                'id_material' => $parante->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '2.50',
                'id_material' => $gancho->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [ // 2 hojas
                'descuento' => '13.00',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [ // 3 hojas 
                'descuento' => '15.50',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [ // 4 hojas
                'descuento' => '25.00',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '2.50',
                'id_material' => $union_de_hoja->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [ // LINEA 25
                'descuento' => '1.60',
                'id_material' => $riel_superior->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '1.60',
                'id_material' => $riel_inferior->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '0.00',
                'id_material' => $jamba->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '3.50',
                'id_material' => $parante->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '3.50',
                'id_material' => $gancho->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [ // 2 hojas
                'descuento' => '16.00',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [ // 3 hojas
                'descuento' => '19.50',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [ // 4 hojas
                'descuento' => '30.00',
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '0.00',
                'id_material' => $union_de_hoja->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
        ];
        foreach ($descuento as $des) {
            Descuento::create($des);
        }

        // === DESCUENTO VIDRIOS ====
        $descuento_vidrios = [
            // vidrio - linea 20
            [
                'descuento' => '8.20',
                'id_material' => $alto_vidrio->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            [
                'descuento' => '1.60',
                'id_material' => $ancho_vidrio->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_20->id_linea,
            ],
            // vidrio linea 25
            [
                'descuento' => '11.70',
                'id_material' => $alto_vidrio->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
            [
                'descuento' => '1.30',
                'id_material' => $ancho_vidrio->id_material,
                'id_unidadmedida' => $CM->id_unidadmedida,
                'id_linea' => $linea_25->id_linea,
            ],
        ];
        foreach ($descuento_vidrios as $desvidrio) {
            Descuentosvidrio::create($desvidrio);
        }

        // === CALCANTIDADES ===
        $calcantidades = [
            [
                'cantidad' => 1, // no cambia
                'id_material' => $riel_superior->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 1, // no cambia
                'id_material' => $riel_inferior->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 2, // no cambia
                'id_material' => $jamba->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 1, // si cambia: parante = 1 * cantidad_de_hojas
                'id_material' => $parante->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 1, // si cambia: gancho = 1 * cantidad_de_hojas
                'id_material' => $gancho->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 2, // si cambia: zocalo = 2 * cantidad_de_hojas
                'id_material' => $zocalo->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
            [
                'cantidad' => 4, // si cambia: union_de_hoja = si la cantidad_de_hojas es 4 se pone 4 y si no se pone 0
                'id_material' => $union_de_hoja->id_material,
                'id_unidadmedida' => $PIEZA->id_unidadmedida,
            ],
        ];
        foreach ($calcantidades as $calcant) {
            Calcantidade::create($calcant);
        }
    }
}
