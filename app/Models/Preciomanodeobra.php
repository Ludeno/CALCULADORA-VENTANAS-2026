<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preciomanodeobra extends Model
{
    use HasFactory;

    use SoftDeletes;

    // protegemos la primaryKey
    protected $primaryKey = 'id_precio_mano_obra';

    // protegemos los demas datos
    protected $fillable = [
        'mano_obra',
        'costo',
        'deleted_at',
    ];
}
