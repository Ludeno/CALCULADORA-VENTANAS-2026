<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Precioestructura extends Model
{
    use HasFactory;

    use SoftDeletes;

    // id de la migracion 
    protected $primaryKey = 'id_precio_estructura';

    // proteccion de los campos
    protected $fillable = [
        'estructura',
        'precio_unitario',
        'porcentaje_descuento_para_lineas_20',
        'deleted_at'
    ];
}
