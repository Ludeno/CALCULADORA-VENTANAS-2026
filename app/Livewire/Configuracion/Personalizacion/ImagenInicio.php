<?php

namespace App\Livewire\Configuracion\Personalizacion;

use App\Models\ConfiguracionSistema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class ImagenInicio extends Component
{
    use WithFileUploads;

    public $nuevas = [];

    /**
     * Al elegir las imágenes (hasta 3) se validan y se guardan de inmediato,
     * reemplazando las anteriores.
     */
    public function updatedNuevas()
    {
        try {
            $this->validate([
                'nuevas' => ['array', 'max:3'],
                'nuevas.*' => ['image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            ], [
                'nuevas.max' => 'Puedes elegir hasta 3 imágenes.',
                'nuevas.*.image' => 'Cada archivo debe ser una imagen.',
                'nuevas.*.mimes' => 'Las imágenes deben ser PNG, JPG o WebP.',
                'nuevas.*.max' => 'Cada imagen puede pesar como máximo 4 MB.',
            ]);
        } catch (ValidationException $e) {
            $this->reset('nuevas');
            throw $e;
        }

        $config = ConfiguracionSistema::actual();

        // Las imágenes se guardan dentro de la base de datos (data URI), así se muestran
        // siempre, en cualquier hosting, sin depender de carpetas ni enlaces.
        $imagenes = [];
        foreach ($this->nuevas as $archivo) {
            $imagenes[] = $this->convertirADataUri($archivo->getRealPath(), $archivo->getMimeType());
        }

        // Limpia archivos de versiones anteriores que estaban guardados como ruta.
        foreach ($config->imagenes_inicio ?? [] as $ruta) {
            if (! str_starts_with($ruta, 'data:')) {
                Storage::disk('public')->delete($ruta);
            }
        }

        $config->update(['imagenes_inicio' => $imagenes]);

        $this->reset('nuevas');

        session()->flash('success', 'La imagen de inicio se actualizó correctamente.');
    }

    /**
     * Reduce la imagen a 1600 px de ancho máximo (JPEG) para que pese poco
     * y la convierte a data URI. Si GD no está disponible, la guarda tal cual.
     */
    private function convertirADataUri(string $ruta, ?string $mime): string
    {
        $contenido = file_get_contents($ruta);

        try {
            if (function_exists('imagecreatefromstring') && ($origen = @imagecreatefromstring($contenido))) {
                $ancho = imagesx($origen);
                $alto = imagesy($origen);
                $nuevoAncho = min($ancho, 1600);
                $nuevoAlto = (int) round($alto * ($nuevoAncho / $ancho));

                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagefill($destino, 0, 0, imagecolorallocate($destino, 255, 255, 255));
                imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

                ob_start();
                imagejpeg($destino, null, 82);
                $contenido = ob_get_clean();
                $mime = 'image/jpeg';

                imagedestroy($origen);
                imagedestroy($destino);
            }
        } catch (\Throwable $e) {
            // Si algo falla se guarda la imagen original.
        }

        return 'data:' . ($mime ?: 'image/jpeg') . ';base64,' . base64_encode($contenido);
    }

    public function render()
    {
        $config = ConfiguracionSistema::actual();

        return view('livewire.configuracion.personalizacion.imagen-inicio', [
            'imagenes' => $config->imagenes_inicio_urls,
        ]);
    }
}
