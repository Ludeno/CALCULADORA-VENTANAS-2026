<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Revestimiento extends Model
{
    use HasFactory;

    // eliminacion logica
    use SoftDeletes;

    // ponemos la id de la migracion
    protected $primaryKey = 'id_revestimiento';

    // ponemos los campos de la tabla 
    protected $fillable = [
        'revestimineto',
        'precio_uintario',
        'id_unidadmedida',
        'deleted_at',
    ];

    // relacion unidadmedidas (1) a revestimientos (1)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    }

    // relacion revestimiento (N) a materiaprimas (N)
    public function materiaprimas()
    {
        return $this->hasmany(Materiaprima::class, 'id_revestimiento', 'id_revestimiento');
    }
}
