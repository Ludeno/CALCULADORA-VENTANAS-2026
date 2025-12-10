<?php

namespace App\Livewire;

use App\Models\Linea;
use App\Models\Revestimiento;
use Livewire\Component;

class Calculadora extends Component
{
    // TRAEMOS LOS DATOS DE LA TABLA REVESTIMIENTO 
    public $revestimientos;

    //TRAEMOS LOS DATOS DE TODAS LAS LINEAS
    public $lineas;

    // CREATE FORM (CALCULOS)
    public $alto;
    public $ancho;
    public $cantidad_hojas;
    public $cantidad_ventanas;
    public $option_linea;

    public function mount()
    {
        // cargamos los datos de la tabla revestimiento
        $this->revestimientos = Revestimiento::all();

        // cargamos todas las lineas
        $this->lineas = Linea::all();

        // Inicializamos el cálculo
        $this->calcularResultados();
    }

    // Se llama cuando cualquier propiedad cambia
    public function updated($propertyName)
    {
        $this->calcularResultados();
    }

    // aqui calculamos todos los calculos nesesarios
    public function calcularResultados(){
        //  ========= SI ES LINEA 20 =========
        if($this->option_linea == '20'){
            $this->calcularLinea20();
        }
        //  ========= SI ES LINEA 25 =========
        if($this->option_linea == '25'){
            $this->calcularLinea25();
        }
    }

    // CALCULAMOS SI ES LINEA 20
    public function calcularLinea20(){
        
    }

    public function render()
    {
        return view('livewire.calculadora');
    }
}
