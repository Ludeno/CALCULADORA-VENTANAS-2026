<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perfileria extends Model
{
    use HasFactory;

    //ussamoa la eliminacion logica 
    use SoftDeletes;

    // protehemos la primary key 
    protected $primaryKey = 'id_perfileria';

    // protejemos los demas datos
    protected $fillable = [
        'perfileria',
        'precio_unitario',
        'id_unidadmedida',
        'deleted_at',
    ];

    // relacion unidadmedidas (1) a perfilerias (N)
    public function unidadmedidas()
    {
        return $this->belongsTo(Unidadmedida::class, 'id_unidadmedida', 'id_unidadmedida');
    } 
}
