<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unidadmedida extends Model
{
    use HasFactory;

    // eliminacion logica
    use SoftDeletes;

    // ponemos la id de la migracion
    protected $primaryKey = 'id_unidadmedida';

    // ponemos los campos de la tabla
    protected $fillable = [
        'unidad_medida',
        'deleted_at',
    ];

    // relacion unidadmedidas (1) a revestimientos (N)
    public function revestimientos()
    {
        return $this->hasMany(Revestimiento::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a accesorios (N)
    public function accesorios()
    {
        return $this->hasMany(Accesorio::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a perfilerias (N)
    public function perfilerias()
    {
        return $this->hasMany(Perfileria::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a descuentos (N)
    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a calcantidades (N)
    public function cantidades()
    {
        return $this->hasMany(Calcantidade::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a descuentosvidrios (N)
    public function descuentosvidrios()
    {
        return $this->hasMany(descuentosvidrio::class, 'id_unidadmedida', 'id_unidadmedida');
    }
}
