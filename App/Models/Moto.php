<?php

namespace App\Models; // Definición del espacio de nombres
class Moto extends Vehiculo{
    private bool $sidecar;

    public function __construct (int $id, string $marca, string $modelo, int $anio, string $tipo, bool $sidecar) {
        parent::__construct($id, $marca, $modelo, $anio, $tipo);
        $this->sidecar = $sidecar;
    }
  
    public function getSidecar(): bool {
        return $this->sidecar;
    }

    public function setSidecar(bool $sidecar): void {
        $this->sidecar = $sidecar;
    }

    
}