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
        'subtotal',
        'id_descuento',
    ];

    // Relación con revestimientos a través de MateriaPrima
    public function revestimientos()
    {
        return $this->hasManyThrough(
            Revestimiento::class,   // modelo final
            MateriaPrima::class,    // pivote con datos
            'id_ventana',           // FK de MateriaPrima hacia Ventana
            'id_revestimiento',     // PK de Revestimiento
            'id_ventana',           // PK de Ventana
            'id_revestimiento'      // FK de MateriaPrima hacia Revestimiento
        );
    }

    // Relación con perfilerias
    public function perfilerias()
    {
        return $this->hasManyThrough(
            Perfileria::class,
            MateriaPrima::class,
            'id_ventana',
            'id_perfileria',
            'id_ventana',
            'id_perfileria'
        );
    }

    // Relación con accesorios
    public function accesorios()
    {
        return $this->hasManyThrough(
            Accesorio::class,
            MateriaPrima::class,
            'id_ventana',
            'id_accesorio',
            'id_ventana',
            'id_accesorio'
        );
    }

    // clientes (0) a ventanas (N)
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    // descuentos (1) a ventanas (N)
    public function descuento()
    {
        return $this->belongsTo(Descuento::class, 'id_descuento', 'id_descuento');
    }

    // calcantidades (1) a ventanas (N)
    public function calcantidades()
    {
        return $this->belongsTo(Calcantidade::class, 'id_calcantidad', 'id_calcantidad');
    }

    // ventanas (1) a cotizaciones (N)
    public function cotizaciones()
    {
        return $this->hasMany(Cotizacione::class, 'id_ventana', 'id_ventana');
    }
}
