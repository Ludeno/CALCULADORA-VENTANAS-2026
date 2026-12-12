<?php

namespace App\Livewire;

use Livewire\Component;

class ImprimirCentro extends Component
{
    public function render()
    {
        return view('livewire.imprimir-centro', [
            'tarjetas' => [
                ['titulo' => 'Cotizaciones', 'texto' => 'Imprimir cotizaciones.', 'icono' => 'ti-file-invoice', 'url' => route('imprimir.documentos', ['grupo' => 'cotizaciones'])],
                ['titulo' => 'Informes', 'texto' => 'Imprimir informes de corte.', 'icono' => 'ti-chart-bar', 'url' => route('imprimir.documentos', ['grupo' => 'informes'])],
                ['titulo' => 'Solicitudes', 'texto' => 'Imprimir solicitudes de material.', 'icono' => 'ti-clipboard-list', 'url' => route('solicitudes.index')],
                ['titulo' => 'Seguimiento', 'texto' => 'Imprimir seguimiento de clientes.', 'icono' => 'ti-history', 'url' => route('seguimiento.index')],
                ['titulo' => 'Documentos Recientes', 'texto' => 'Acceso rápido a tus últimas cotizaciones.', 'icono' => 'ti-files', 'url' => route('imprimir.documentos', ['grupo' => 'cotizaciones'])],
            ],
        ]);
    }
}