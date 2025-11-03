<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <title>Vehículos Registrados</title>
</head>

<body>
  <h1>Total de Vehiculos Registrados</h1>

  <?php if (!empty($vehiculos)): ?>
    <ul>
      <?php foreach ($vehiculos as $v): ?>
        <li>
          <strong>ID:</strong> <?= $v->getId() ?>,
          <strong>Marca:</strong> <?= $v->getMarca() ?>,
          <strong>Modelo:</strong> <?= $v->getModelo() ?>,
          <strong>Año:</strong> <?= $v->getAnio() ?>,
          <strong>Tipo:</strong> <?= $v->getTipo() ?>,
          <?php if ($v->getTipo() === 'coche'): ?>
          <strong>Puertas:</strong> <?= $v->getPuertas() ?>.
          <?php elseif ($v->getTipo() === 'moto'): ?>
          <strong>Sidecar:</strong> <?= $v->getSidecar() ?  'Sí' : 'No' ?>.
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No hay vehículos registrados.</p>
  <?php endif; ?>

  <?php $ultimoVehiculo = end($vehiculos); // ultimo objeto del array
  if ($ultimoVehiculo): ?>
    <h2>Último vehiculo registrado: <?= $ultimoVehiculo->getMarca() ?> <?= $ultimoVehiculo->getModelo() ?></h2>
    <ul>
      <li>
        <strong>ID:</strong> <?= $ultimoVehiculo->getId() ?>,
        <strong>Marca:</strong> <?= $ultimoVehiculo->getMarca() ?>,
        <strong>Modelo:</strong> <?= $ultimoVehiculo->getModelo() ?>,
        <strong>Año:</strong> <?= $ultimoVehiculo->getAnio() ?>,
        <strong>Tipo:</strong> <?= $ultimoVehiculo->getTipo() ?>,
        <?php if ($ultimoVehiculo->getTipo() === 'coche'): ?>
        <strong>Puertas:</strong> <?= $ultimoVehiculo->getPuertas() ?>
        <?php elseif ($ultimoVehiculo->getTipo() === 'moto'): ?>
        <strong>Sidecar:</strong> <?= ($ultimoVehiculo->getSidecar() ==1 ? 'Sí' : 'No') ?>
        <?php endif; ?>
      </li>
    </ul>
  <?php endif; ?>

  <a href="index.php">Volver</a>
</body>

</html>