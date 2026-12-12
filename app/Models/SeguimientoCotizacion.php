<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoCotizacion extends Model
{
    protected $table = 'seguimientos_cotizacion';

    protected $fillable = [
        'id_cotizacion',
        'contactado',
        'contactado_el',
    ];

    protected $casts = [
        'contactado'    => 'boolean',
        'contactado_el' => 'datetime',
    ];
}