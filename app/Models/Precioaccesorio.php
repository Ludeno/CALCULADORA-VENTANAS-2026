<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Precioaccesorio extends Model
{
    use HasFactory;

    use SoftDeletes;

    // id de la migracion
    protected $primaryKey = 'id_precio_accesorio';

    // proteccion de los campos
    protected $fillable = [
        'accesorio',
        'precio_unitario',
        'unidad',
        'deleted_at'
    ];
}