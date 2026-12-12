<?php

namespace App\Services\computosMetricos\body;

use Illuminate\Http\Request;

// services ============================================================
// inicializadores
use App\Services\inicializadores\A_inicializador;
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\conversionCentimetro;
// computos metricos - funciones
use App\Services\computosMetricos\funciones\longitud;
use App\Services\computosMetricos\funciones\longitudMasDescuento;
use App\Services\computosMetricos\funciones\cantidadCalculada;
use App\Services\computosMetricos\funciones\calPerfilAluminio;
use App\Services\computosMetricos\funciones\totalLineales;
use App\Services\computosMetricos\funciones\totalBarras;
// accesorios


class C_cm_computosMetricos
{
    // constructor
    public function __construct(
        private conversionCentimetro $convertirCentimetros,
        private A_inicializador $inicializador,
        private longitud $longitud,
        private longitudMasDescuento $longitudMasDescuento,
        private cantidadCalculada $cantidadCalculada,
        private calPerfilAluminio $calPerfilAluminio,
        private totalLineales $total_lineales,
        private totalBarras $total_barras
    ) {}

    // funcion para sacar los computos metricos
    public function computosMetricos(float $linea, float $alto, float $ancho, float $cantidad, float $cantidadHojas, string $tipoDeVidrio)
    {

        // hacemos la conversion a centimetros de los datos enviados en metros
        $centimetros = $this->convertirCentimetros->convertirCentimetros($alto, $ancho);



        // mandamos este dato solo para mostrar la longitud
        $longitud = $this->longitud->longitudView($centimetros, $cantidadHojas);

        // mandamos los datos a la funcion linea para saber con cual descuento trabajaremos
        $datos_lineas = $this->inicializador->linea20o25($linea, $cantidadHojas);

        // calculamos la longitud mas el descuento
        $longitudDescuento = $this->longitudMasDescuento->longitudMasDescuento($centimetros, $datos_lineas, $cantidadHojas);

        // calculamos con que cantidades trabajaremos
        $cantCalculada = $this->cantidadCalculada->CantidadCalculada($cantidadHojas);

        // calculamos el perfil de aluminio
        $calPerfil = $this->calPerfilAluminio->CalcularPerfilAluminio($longitudDescuento, $cantCalculada);



        // sumammos los perfiles de aluminio calculados
        $lineales = $this->total_lineales->totalLineales($calPerfil);
        // total cantidad de barras 
        $barras = $this->total_barras->totalBarras($lineales);



        // retornamos datos en json
        return [
            "longitud" => $longitud,
            "descuento" => $datos_lineas,
            "longitud_descuento" => $longitudDescuento,
            "cant_calculada" => $cantCalculada,
            "perfil_aluminio" => $calPerfil,
            "total_lineales" => $lineales,
            "total_barras" => $barras
        ];
    }
}
