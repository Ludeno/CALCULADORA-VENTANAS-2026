<?php

namespace App\Livewire;

use App\Models\Linea;
use App\Models\Revestimiento;
use App\Models\Ventana;
use Exception;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Calculadora extends Component
{
    // ID DEL USUARIO LOGUEADO
    public $user_id;

    //TRAEMOS LOS DATOS
    // LINEAS
    public $lineas;
    // REVESTIMIENTO 
    public $revestimientos;
    // DECUENTOS
    public $descuentos;

    // CREATE FORM (CALCULOS - VENTANAS)
    public $alto;
    public $ancho;
    public $cantidad_hojas;
    public $cantidad_ventanas;
    public $option_linea;
    public $option_revestimiento;

    public function mount()
    {
        // cargamos los datos de la tabla revestimiento
        $this->revestimientos = Revestimiento::all();

        // cargamos todas las lineas
        $this->lineas = Linea::all();

        // Inicializamos el cálculo
        $this->calcularResultados();

        // obtenemos el id del usuario logueado
        $this->user_id = Auth::id();
    }

    // Se llama cuando cualquier propiedad cambia
    public function updated($propertyName)
    {
        $this->calcularResultados();
    }

    // BTN INSERTAR VENTANA
    public function insertarVentana()
    {
        $this->validate(
            [
                'alto' => 'required|numeric',
                'ancho' => 'required|numeric',
                'cantidad_hojas' => 'required|in:2,3,4',
                'cantidad_ventanas' => 'required|numeric',
                'option_linea' => 'required|exists:lineas,id_linea',
                'option_revestimiento' => 'required|exists:revestimientos,id_revestimiento',
            ],
            [
                'alto.required' => 'El alto es requerido.',
                'ancho.required' => 'El ancho es requerido.',
                'cantidad_hojas.required' => 'La cantidad de hojas es requerida.',
                'cantidad_ventanas.required' => 'La cantidad de ventanas es requerida.',
                'option_linea.required' => 'La linea es requerida.',
                'option_revestimiento.required' => 'El revestimiento es requerido.',
                'alto.numeric' => 'El alto debe ser un número.',
                'ancho.numeric' => 'El ancho debe ser un número.',
                'cantidad_ventanas.numeric' => 'La cantidad de ventanas debe ser un número.',
            ]
        );

        try{
            // añadimos la ventana
            Ventana::create([
               'alto' => $this->alto,
               'ancho' => $this->ancho,
               'cantidad_hojas' => $this->cantidad_hojas,
               'cantidad_ventanas' => $this->cantidad_ventanas,
               'id_linea' => $this->option_linea,
               'id_revestimiento' => $this->option_revestimiento,
               'id_user' => $this->user_id
            ]);
        }catch(\Exception $e){}
    }

    // aqui calculamos todos los calculos nesesarios BTN
    public function calcularResultados()
    {
        //  ========= SI ES LINEA 20 =========
        if ($this->option_linea == '20') {
            $this->calcularLinea20();
        }
        //  ========= SI ES LINEA 25 =========
        if ($this->option_linea == '25') {
            $this->calcularLinea25();
        }
    }

    // CALCULAMOS SI ES LINEA 20
    public function calcularLinea20() {}

    // BTN PARA IMPRIMIR "VER COMPUTOS METRICOS"
    public function imprimircomputosmetricos() {}

    public function render()
    {
        return view('livewire.calculadora');
    }
}
