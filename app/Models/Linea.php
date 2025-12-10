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

    // linea (1) a ventanas (N)
    public function ventanas()
    {
        return $this->hasMany(Ventana::class, 'id_linea', 'id_linea');
    }

    // linea (1) a descuentosvidrios (N)
    public function descuentosvidrios()
    {
        return $this->hasMany(Descuentosvidrio::class, 'id_linea', 'id_linea');
    }
}
