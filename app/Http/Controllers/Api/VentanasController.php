<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VentanasController extends Controller
{
    public function index()
    {
        // retornamos a la vista
        return view('frontend.ventanas.index');
    }
}
