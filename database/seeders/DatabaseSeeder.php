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
    }
}
