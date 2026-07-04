<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ventana extends Model
{
    use HasFactory;

    // usamos eliminacion logica 
    use SoftDeletes;

    // protegemos nuestra primary key 
    protected $primaryKey = 'id_ventana';

    // protegemnos los demas datos
    protected $fillable = [
        'alto',
        'ancho',
        'cantidad',
        'Area_m2',
        'numero_de_hojas',
        'id_user',
    ];

    // clientes (0) a ventanas (N)
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    // linea (1) a ventanas (N)
    public function lineas()
    {
        return $this->belongsTo(Linea::class, 'id_linea', 'id_linea');
    }

    // revestimiento (1) a ventanas (N)
    public function revestimientos()
    {
        return $this->belongsTo(Revestimiento::class, 'id_revestimiento', 'id_revestimiento');
    }

}
