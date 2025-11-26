<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Calcantidade extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;

    // protegemos la llave primaria
    protected $primaryKey = 'id_calcantidad';

    //protegemos los demas datos
    protected $fillable = [
        'cantidad',
        'delete_at',
    ];

    // materiales (1) a calcantidades (1)
    public function materiales()
    {
        return $this->belongsTo(Materiale::class, 'id_material', 'id_material');
    }

    // relacion unidadmedidas (1) a calcantidades (N)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // calcantidades (1) a ventanas (N)
    public function ventanas()
    {
        return $this->hasMany(Ventana::class, 'id_calcantidad', 'id_calcantidad');
    }
}
