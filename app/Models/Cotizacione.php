<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cotizacione extends Model
{
    use HasFactory;

    // usamos la eliminacion logica
    use SoftDeletes;

    // protegemos la llave primaria
    protected $primaryKey = 'id_cotizacion';

    //protegemos los demas datos
    protected $fillable = [
        'longitud_calculada_cm',
        'perfil_aluminio_cm',
        'delete_at',
    ];

    // ventanas (1) a cotizaciones (N)
    public function ventanas()
    {
        return $this->belongsTo(Ventana::class, 'id_ventana', 'id_ventana');
    }
}
