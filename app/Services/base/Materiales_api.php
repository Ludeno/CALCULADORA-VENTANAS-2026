<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Materiales_api extends ApiService
{
    // get - todos los materiales (perfileria, accesorios y revestimientos) con su id
    public function todos()
    {
        return $this->client()
            ->get($this->apiUrl() . '/materiales')
            ->json();
    }

    // get - ids de los materiales agregados por el usuario
    public function personalizados()
    {
        return $this->client()
            ->get($this->apiUrl() . '/materiales_personalizados')
            ->json();
    }

    // post - creamos un material (perfil, accesorio o revestimiento)
    // La API espera los campos sueltos: tipo, nombre, precio, unidad, descuento, dividir
    public function crear(array $material)
    {
        return $this->client()
            ->post(
                $this->apiUrl() . '/material',
                $material
            )
            ->json();
    }

    // put - editamos nombre, precio y unidad de un material
    // (si el calculo usa el material por su nombre, la API solo cambia precio y unidad)
    public function actualizar(string $tipo, int $id, array $material)
    {
        return $this->client()
            ->put(
                $this->apiUrl() . "/material/{$tipo}/{$id}",
                $material
            )
            ->json();
    }

    // delete - eliminamos un material
    public function eliminar(string $tipo, int $id)
    {
        return $this->client()
            ->delete($this->apiUrl() . "/material/{$tipo}/{$id}")
            ->json();
    }
}