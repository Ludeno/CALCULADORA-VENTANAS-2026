<?php

namespace App\Livewire\Ventanas\Body;

use Livewire\Component;

// api - base - Cotizacion_api
use App\Services\base\Cotizacion_api;
use Carbon\Carbon;

class Listaventanas extends Component
{

    // variables
    public $cotizaciones = [];
    // select
    public int $id_cotizacion = 0;



    // constructor del componente o precargador de datos
    public function mount(Cotizacion_api $cotizacion_api)
    {
        // cargamos los datos de cotizaciones
        $this->cotizaciones = $cotizacion_api->cotizaciones();
    }



    // metodo que recibe la id_cotizacion dependiendo de lo que se envia en el select
    public function accion(string $valor)
    {
        [$accion, $id_cotizacion] = explode('-', $valor);
        switch ($accion) {
            case 'editar':
                break;
            case 'eliminar':
                break;
            case 'pdf':
                // mandamos la id_cotizacion al controlador CotizacionPdfController.php
                return redirect()->route(
                    'pdf.cotizacion',
                    [
                        'cotizacion' => (int) $id_cotizacion
                    ]
                );
        }
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.ventanas.body.listaventanas');
    }
}
