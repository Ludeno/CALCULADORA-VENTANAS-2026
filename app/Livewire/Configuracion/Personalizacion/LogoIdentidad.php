<?php

namespace App\Livewire\Configuracion\Personalizacion;

use App\Models\ConfiguracionSistema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class LogoIdentidad extends Component
{
    use WithFileUploads;

    public $logo;
    public $favicon;
    public $nombre_sistema = '';
    public $eslogan = '';

    protected array $reglasLogo = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'];
    protected array $reglasFavicon = ['nullable', 'mimes:png,ico', 'max:1024'];

    /** Peso máximo (en bytes) de la imagen ya reducida que se guarda en la base de datos. */
    private const PESO_MAXIMO = 300 * 1024;

    public function mount()
    {
        $c = ConfiguracionSistema::actual();

        $this->nombre_sistema = $c->nombre_sistema ?? '';
        $this->eslogan = $c->eslogan ?? '';
    }

    public function updatedLogo()
    {
        try {
            $this->validateOnly('logo', ['logo' => $this->reglasLogo]);
        } catch (ValidationException $e) {
            $this->reset('logo');
            throw $e;
        }
    }

    public function updatedFavicon()
    {
        try {
            $this->validateOnly('favicon', ['favicon' => $this->reglasFavicon]);
        } catch (ValidationException $e) {
            $this->reset('favicon');
            throw $e;
        }
    }

    /**
     * Reduce la imagen (lado mayor = $maximo px) y la convierte en texto (data URI)
     * para guardarla en la base de datos sin superar el límite de MySQL.
     */
    private function aDataUri($archivo, string $campo, int $maximo): string
    {
        $contenido = $archivo->get();
        $extension = strtolower($archivo->getClientOriginalExtension());

        // Los .ico no se pueden redimensionar con GD: se guardan tal cual si son livianos.
        if ($extension === 'ico' || ! function_exists('imagecreatefromstring')) {
            $mime = $extension === 'ico' ? 'image/x-icon' : ($extension === 'png' ? 'image/png' : 'image/jpeg');

            return $this->empaquetar($contenido, $mime, $campo);
        }

        $origen = @imagecreatefromstring($contenido);

        if (! $origen) {
            throw ValidationException::withMessages([$campo => 'No se pudo leer la imagen. Prueba con otro archivo PNG o JPG.']);
        }

        $ancho = imagesx($origen);
        $alto = imagesy($origen);
        $escala = min(1, $maximo / max($ancho, $alto));
        $nuevoAncho = max(1, (int) round($ancho * $escala));
        $nuevoAlto = max(1, (int) round($alto * $escala));

        $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        imagealphablending($destino, false);
        imagesavealpha($destino, true);
        imagefill($destino, 0, 0, imagecolorallocatealpha($destino, 0, 0, 0, 127));
        imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

        $esJpg = in_array($extension, ['jpg', 'jpeg'], true);

        ob_start();
        if ($esJpg) {
            // Los JPG no tienen transparencia: se pone fondo blanco y se guarda liviano.
            $fondo = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
            imagefill($fondo, 0, 0, imagecolorallocate($fondo, 255, 255, 255));
            imagecopy($fondo, $destino, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto);
            imagejpeg($fondo, null, 85);
            imagedestroy($fondo);
        } else {
            imagepng($destino, null, 9);
        }
        $binario = ob_get_clean();

        imagedestroy($origen);
        imagedestroy($destino);

        return $this->empaquetar($binario, $esJpg ? 'image/jpeg' : 'image/png', $campo);
    }

    private function empaquetar(string $binario, string $mime, string $campo): string
    {
        if (strlen($binario) > self::PESO_MAXIMO) {
            throw ValidationException::withMessages([
                $campo => 'La imagen es muy pesada incluso reducida. Usa una más simple (por ejemplo un PNG de logo sin fotos).',
            ]);
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binario);
    }

    /**
     * Si el valor anterior era un archivo en disco (registro antiguo), lo elimina.
     */
    private function borrarArchivoAntiguo(?string $valor): void
    {
        if ($valor && ! str_starts_with($valor, 'data:')) {
            try {
                Storage::disk('public')->delete($valor);
            } catch (\Throwable $e) {
                // no es importante si no se puede borrar
            }
        }
    }

    public function quitarLogo()
    {
        $c = ConfiguracionSistema::actual();

        $this->borrarArchivoAntiguo($c->logo);
        $c->update(['logo' => null]);

        session()->flash('success', 'El logo se quitó correctamente.');

        return $this->redirect(route('personalizacion.sistema', 'logo-identidad'));
    }

    public function quitarFavicon()
    {
        $c = ConfiguracionSistema::actual();

        $this->borrarArchivoAntiguo($c->favicon);
        $c->update(['favicon' => null]);

        session()->flash('success', 'El favicon se quitó correctamente.');

        return $this->redirect(route('personalizacion.sistema', 'logo-identidad'));
    }

    public function guardar()
    {
        $this->validate([
            'logo' => $this->reglasLogo,
            'favicon' => $this->reglasFavicon,
            'nombre_sistema' => ['required', 'string', 'max:255'],
            'eslogan' => ['nullable', 'string', 'max:255'],
        ]);

        $c = ConfiguracionSistema::actual();

        $cambios = [
            'nombre_sistema' => $this->nombre_sistema,
            'eslogan' => $this->eslogan,
        ];

        $logoAnterior = $c->logo;
        $faviconAnterior = $c->favicon;

        try {
            if ($this->logo) {
                $cambios['logo'] = $this->aDataUri($this->logo, 'logo', 400);
            }

            if ($this->favicon) {
                $cambios['favicon'] = $this->aDataUri($this->favicon, 'favicon', 128);
            }

            $c->update($cambios);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // En vez de un error 500, se muestra el motivo en pantalla y se anota en storage/logs.
            Log::error('Error al guardar logo e identidad: ' . $e->getMessage());

            $this->addError('logo', 'No se pudo guardar: ' . mb_substr($e->getMessage(), 0, 180));

            return;
        }

        if ($this->logo) {
            $this->borrarArchivoAntiguo($logoAnterior);
        }

        if ($this->favicon) {
            $this->borrarArchivoAntiguo($faviconAnterior);
        }

        $this->reset('logo', 'favicon');

        session()->flash('success', 'La identidad visual se guardó correctamente.');

        // Recarga la página para que el menú lateral y el favicon ya muestren lo nuevo.
        return $this->redirect(route('personalizacion.sistema', 'logo-identidad'));
    }

    public function render()
    {
        return view('livewire.configuracion.personalizacion.logo-identidad', [
            'config' => ConfiguracionSistema::actual(),
        ]);
    }
}