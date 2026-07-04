<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index()
    {
        // retornamos a la vista 
        return view('frontend.cotizacion.index');
    }
}
