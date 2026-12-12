<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preciovidrio extends Model
{
    use HasFactory;

    use SoftDeletes;

    // id de la migracion
    protected $primaryKey = "id_precio_vidrio";

    // proteccion de los datos 
    protected $fillable = [
        'tipo_vidrio',
        'precio',
        'dividir_el_precio',
        'deleted_at'
    ];
}
