<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;


// API ============================================
use App\Services\base\Cotizacion_api;

// otros servicios
use Carbon\Carbon;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class ICPerfilesYVidriosPdfController extends Controller
{
    // constructor
    public function __construct(
        private Cotizacion_api $cotizacion_api
    ) {}

    // informe de cortes COMPLETO (perfiles + vidrios) - como estaba
    public function ic_perfiles_y_vidrios_pdf(int $id_cotizacion)
    {
        return $this->generar($id_cotizacion, 'todo');
    }

    // informe de cortes SOLO de perfiles
    public function ic_perfiles_pdf(int $id_cotizacion)
    {
        return $this->generar($id_cotizacion, 'perfiles');
    }

    // informe de cortes SOLO de vidrios
    public function ic_vidrios_pdf(int $id_cotizacion)
    {
        return $this->generar($id_cotizacion, 'vidrios');
    }

    // arma el pdf segun la parte pedida: 'todo' | 'perfiles' | 'vidrios'
    private function generar(int $id_cotizacion, string $parte)
    {
        // enviamos a la api el id_cotizacion recibido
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

        // nombre del documento y del archivo segun la parte
        $titulo = match ($parte) {
            'perfiles' => 'Informe de Corte de Perfiles',
            'vidrios'  => 'Informe de Corte de Vidrios',
            default    => 'Informe de Corte',
        };

        $archivo = match ($parte) {
            'perfiles' => "ic_perfiles_{$id_cotizacion}.pdf",
            'vidrios'  => "ic_vidrios_{$id_cotizacion}.pdf",
            default    => "ic_perfiles_y_vidrios_{$id_cotizacion}.pdf",
        };

        // pdf 
        $pdf = Pdf::loadView(
            'pdf.ic_perfiles_y_vidrios',
            compact('datos', 'fecha', 'ventanas', 'parte', 'titulo')
        )->setPaper('a4', 'landscape');

        // retornamos 
        return $pdf->stream($archivo);
    }
}