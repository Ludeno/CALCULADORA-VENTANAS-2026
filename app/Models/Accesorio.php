<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accesorio extends Model
{
    use HasFactory;

    // usamamosa eliminacion logica
    use SoftDeletes;

    // protegemos la primary key
    protected $primaryKey = 'id_accesorio';

    // datos de la tabla 
    protected $fillable = [
        'accesorio',
        'precio_unitario',
        'id_unidadmedida',
        'deleted_at',
    ];
    
    // relacion unidadmedidas (1) a accesorios (1)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    } 
}
