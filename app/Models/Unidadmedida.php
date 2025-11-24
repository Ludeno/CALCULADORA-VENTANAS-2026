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
    protected $table = 'id_unidadmedida';

    // ponemos los campos de la tabla
    protected $fillable = [
        'unidad_medida',
        'deleted_at',
    ];

    // relacion unidadmedidas (1) a revestimientos (1)
    public function revestimientos()
    {
        return $this->hasOne(Revestimiento::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a accesorios (1)
    public function accesorios()
    {
        return $this->hasOne(Accesorio::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion unidadmedidas (1) a perfilerias (1)
    public function prefilerias()
    {
        return $this->hasOne(Perfileria::class, 'id_unidadmedida', 'id_unidadmedida');
    }
}
