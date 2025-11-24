<?php

namespace Database\Seeders;

use App\Models\Accesorio;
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

        // cargamos las meidadas por defecto
        $BARRA = Unidadmedida::create(['unidad_medida' => 'Barra/6mts.']);
        $Mts = Unidadmedida::create(['unidad_medida' => 'Mts.']);
        $PIEZA = Unidadmedida::create(['unidad_medida' => 'PIEZA']);
        $CARTUCHO = Unidadmedida::create(['unidad_medida' => 'CARTUCHO']);
        $LAMINA = Unidadmedida::create(['unidad_medida' => 'LAMINA 4mm']);

        // seeder para poner datos a las tablas de revestimiento, Accesorios y Perfilerias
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
    }
}
