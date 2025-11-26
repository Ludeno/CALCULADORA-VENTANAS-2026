<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Descuento extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;
    
    // protegemos la llave primaria
    protected $primaryKey = 'id_descuento';

    //protegemos los demas datos
    protected $fillable = [
        'descuento',
        'delete_at',
    ];

    // descuentos (1) a ventanas (N)
    public function ventanas()
    {
        return $this->hasMany(Ventana::class, 'id_descuento', 'id_descuento');
    }

    // materiales (1) a descuentos (1)
    public function materiales()
    {
        return $this->belongsTo(Materiale::class, 'id_material', 'id_material');
    }

    // linea (1) a descuentos (N)
    public function lineas()
    {
        return $this->belongsTo(Linea::class, 'id_linea', 'id_linea');
    }

    // unidadmedidas (1) a descuentos (N)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    }
}
