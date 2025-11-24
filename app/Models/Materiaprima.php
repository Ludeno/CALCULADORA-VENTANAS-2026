<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materiaprima extends Model
{
    use HasFactory;

    // usamos la eliminacion logica 
    use SoftDeletes;

    // declaramos la primary key 
    protected $primaryKey = 'id_materiaprima';

    // protegemos los demas campos 
    protected $fillable = [
        'id_ventana',
        'id_revestimiento',
        'id_perfil',
        'id_accesorio',
        'deleted_at',
    ];

    public function ventana()
    {
        return $this->belongsTo(Ventana::class, 'id_ventana');
    }

    // relacion revestimiento (N) a ventanas (N)
    public function revestimiento()
    {
        return $this->belongsTo(Revestimiento::class, 'id_revestimiento');
    }

    // relacion perfilerias (N) a ventanas (N)
    public function perfileria()
    {
        return $this->belongsTo(Perfileria::class, 'id_perfileria');
    }

    // relacion accesorios (N) a ventanas (N)
    public function accesorio()
    {
        return $this->belongsTo(Accesorio::class, 'id_accesorio');
    }
}
