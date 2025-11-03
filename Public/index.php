<?php
declare(strict_types=1);

require_once __DIR__ . '/../Vendor/autoload.php'; // autoload de Composer siempre va primero

use App\Controllers\VehicleController; // usamos el espacio de nombres del controlador

function request(): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    
    $controller = new VehicleController();

    if ($method === 'GET' && isset($_GET['id'])) {
        
        $vehiculo = $controller->getById((int)$_GET['id']); // hay que castear a int pues viene como string desde el formulario

        include __DIR__ . '/../App/Views/vehiculo_get.php';

    } elseif ($method === 'POST' && isset($_POST['jsonPost'])) {
        // nos piden que usemos json_decode para convertir los datos del vehículo introducidos en el formulario 
        // que estan en formato JSON, en un array asociativo. Guardamos el array en $vehiculoData para pasarselo al metod store
        // { "id":11, "tipo": "coche", "marca": "Renault", "modelo": "Clio","anio": 2020, "puertas": 5 }
        // ["id" => 11, "tipo" => "coche", "marca" => "Renault", "modelo" => "Clio", "anio" => 2020, "puertas" => 5]
        $vehiculoData = json_decode($_POST['jsonPost'], true); 

        $vehiculos = $controller->store($vehiculoData);
        
        include __DIR__ . '/../app/Views/vehiculo_post.php';

    } else {
        include __DIR__ . '/index.html';
    }
}

request();