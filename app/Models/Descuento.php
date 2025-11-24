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
        'tipo_de_descuento',
        'riel_superior',
        'riel_inferior',
        'jamba',
        'parante',
        'gancho',
        'zocalo',
        'union_de_hoja',
        'delete_at',
    ];

    // descuentos (1) a clientes (n)
    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'id_descuento', 'id_descuento');
    }
}
