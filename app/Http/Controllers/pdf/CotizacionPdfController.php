<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Services\base\Cotizacion_api;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


// API ============================================
use App\Livewire\Cotizacion\Cotizacion;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CotizacionPdfController extends Controller
{
    // constructor
    public function __construct(
        private Cotizacion_api $cotizacion_api
    ) {}

    // recibimos datos desde el livewire(componente) de resultados 
    public function generar_pdf(int $id_cotizacion)
    {
        // enviamos a la api el id_vetana recibido desde el componente de resultados
        $respuesta = $this->cotizacion_api->id_cotizacion($id_cotizacion);

        // obtenemos los datos de la cotizacion
        $datos = $respuesta['datos_cotizaciones'];

        // obetenemos la fecha en literal
        $fecha = Carbon::parse($datos['created_at'])
            ->locale('es')
            ->isoFormat('[El Alto,] D [de] MMMM [de] YYYY');

        $fecha = Str::ucfirst($fecha);

        // devolvemos las ventanas 
        $ventanas = $respuesta['datos_cotizaciones']['ventanas'];


        // pdf 
        $pdf = Pdf::loadView(
            'pdf.cotizacion',
            compact('datos', 'fecha', 'ventanas')
        );

        // retornamos 
        return $pdf->stream(
            "cotizacion_{$id_cotizacion}.pdf"
        );
    }
}
