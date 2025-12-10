<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materiale extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;
    
    // protegemos la llave primaria
    protected $primaryKey = 'id_material';

    //protegemos los demas datos
    protected $fillable = [
        'material',
        'delete_at',
    ];

    // materiales (1) a calcantidades (1)
    public function calcantidades()
    {
        return $this->hasOne(Calcantidade::class, 'id_material', 'id_material');
    }

    // materiales (1) a descuentos (1)
    public function descuentos()
    {
        return $this->hasOne(Descuento::class, 'id_material', 'id_material');
    }

    // materiales (1) a descuentosvidrios (1)
    public function descuentosvidrios()
    {
        return $this->hasOne(Descuentosvidrio::class, 'id_material', 'id_material');
    }
}
