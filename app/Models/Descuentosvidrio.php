<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Descuentosvidrio extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;
    
    // protegemos la llave primaria
    protected $primaryKey = 'id_descuento_vidrio';

    //protegemos los demas datos
    protected $fillable = [
        'descuento',
        'id_material',
        'id_unidadmedida',
        'id_linea',
        'delete_at',
    ];

    // materiales (1) a descuentosvidrios (1)
    public function materiales()
    {
        return $this->belongsTo(Materiale::class, 'id_material', 'id_material');
    }

    // linea (1) a descuentosvidrios (N)
    public function lineas()
    {
        return $this->belongsTo(Linea::class, 'id_linea', 'id_linea');
    }

    // unidadmedidas (1) a descuentosvidrios (N)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    }
}
