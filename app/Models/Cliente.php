<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory;

    //usamoa la eliminacion logica 
    use SoftDeletes;

    // protegemos la id primaria
    protected $primaryKey = 'id_cliente';

    //protegemos lo demas datos
    protected $fillable = [
        'ci',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'telefono',
        'direccion',
        'deleted_at',
    ];

    // clientes (0) a ventanas (N)
    public function ventana()
    {
        return $this->hasMany(Ventana::class, 'id_cliente', 'id_cliente');
    }

    // descuentos (1) a clientes (N)
    public function descuento()
    {
        return $this->belongsTo(Descuento::class, 'id_descuento', 'id_descuento');
    }
}
