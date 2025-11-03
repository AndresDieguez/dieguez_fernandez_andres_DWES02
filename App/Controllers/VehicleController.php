<?php

namespace App\Controllers;
use App\Models\Vehiculo;
use App\Models\Coche;
use App\Models\Moto;

class VehicleController {

    public function store($vehiculoData): array {
        // llamamos al metodo leerVehiculos() y tenemos todos los vehiculos en un array de objetos de tipo vehiculo
        $vehiculos = $this->leerVehiculos(); 
        // crear un nuevo objeto vehículo según el tipo, moto o coche y añadirlo al array $vehiculos[] que devolveremos
        // si no indicaramos [], $vehiculos = new Coche(...); estaríamos sobrescribiendo toda la lista de vehículos con solo un objeto
        if ($vehiculoData['tipo'] === 'coche') {
            $vehiculos[] = new Coche(
                $vehiculoData['id'],
                $vehiculoData['marca'],
                $vehiculoData['modelo'],
                $vehiculoData['anio'],
                $vehiculoData['tipo'],
                $vehiculoData['puertas']
            );
        } elseif ($vehiculoData['tipo'] === 'moto') {
            $vehiculos[] = new Moto(
                $vehiculoData['id'],
                $vehiculoData['marca'],
                $vehiculoData['modelo'],
                $vehiculoData['anio'],
                $vehiculoData['tipo'],
                $vehiculoData['sidecar']
            );
        }
    // devolvemos el array actualizado de objetos de tipo vehículos (motos y coches)    
        return $vehiculos;  
    }

    public function getById($id): ?Vehiculo{
        
        $vehiculos = $this->leerVehiculos(); // array de objetos Vehiculo (Coche o Moto)
        
        foreach ($vehiculos as $vehiculo) { // Aqui $vehiculo del foreach es un objeto de tipo Vehiculo (Coche o Moto)
            if ($vehiculo->getId() === $id) { // accedemos a la propiedad id del objeto Vehiculo mediante su getter
                return $vehiculo;
            }
        }   
        
        return null;
        
    }
    
    private function leerVehiculos(){
        //Accederá a la ruta donde se encuentra el fichero vehiculos_bbdd.php.
        require_once __DIR__ . '/../Data/Vehiculos_bbdd.php';
        // En este array almacenaremos en el objetos de tipo vehiculo
        $vehiculos = []; 
        
        /* 
            La constante VEHICULOS de vehiculos_bbdd.php tiene como valor un array indexado, 
            y dentro de este, hay 10 arrays asociativos que representan cada vehículo.
            Los índices de esto 10 arrays son numéricos y automáticos 0, 1, 2... 9
            VEHICULOS[1]; // 2º vehículo
            echo VEHICULOS[1]["marca"]; // SEAT

            Este foreach itera sobre los valores del array VEHICULOS que son arrays asociativos,
            y contiene los datos de los vehiculos. Por tanto cada $vehiculo es un vehiculo.
            Estos vehiculos al ser arrays asociativos (no objetos) accedemos a sus valores con $vehiculo['clave'] no con ->
            Utilizaremos estos valores para crear objetos de tipo Vehiculo (Coche o Moto) y que añadimos al array $vehiculos
        */
        foreach (VEHICULOS as $vehiculo) {
            // Parseará los diferentes vehículos a objetos de tipo Coche o Moto, según el atributotipo
            if ($vehiculo['tipo'] === 'coche') { 
                // creamos un objeto Coche y lo añadimos al array
                $vehiculos[] = new Coche( 
                    $vehiculo['id'],
                    $vehiculo['marca'],
                    $vehiculo['modelo'],
                    $vehiculo['anio'],
                    $vehiculo['tipo'],
                    $vehiculo['puertas']
                );
            } elseif ($vehiculo['tipo'] === 'moto') {
                // creamos un objeto Moto y lo añadimos al array
                $vehiculos[] = new Moto( 
                    $vehiculo['id'],
                    $vehiculo['marca'],
                    $vehiculo['modelo'],
                    $vehiculo['anio'],
                    $vehiculo['tipo'],
                    $vehiculo['sidecar']
                );
            }
        }
        return $vehiculos; // devolvemos un array de objetos tipo vehiculo (motos y coches)
    }

}


