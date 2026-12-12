<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Porcentajedeincidencia extends Model
{
    use HasFactory;

    use SoftDeletes;

    // proteccion para la primaryKey
    protected $primaryKey = 'id_porcentaje_incidencia';

    // proteccion para los demas datos
    protected $fillable = [
        'incidencia',
        'porcentaje',
        'deleted_at'
    ];
}
