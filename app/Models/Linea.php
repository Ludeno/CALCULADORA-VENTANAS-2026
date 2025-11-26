<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Linea extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;

    // protegemos la llave primaria
    protected $primaryKey = 'id_linea';

    //protegemos los demas datos
    protected $fillable = [
        'linea',
        'delete_at',
    ];

    // linea (1) a descuentos (N)
    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'id_linea', 'id_linea');
    }
}
