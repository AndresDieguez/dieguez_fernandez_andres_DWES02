<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <title>Vehículo Consultado</title>
</head>

<body>

<?php if ($vehiculo): ?>
  <h1>Vehículo Consultado: <?= $vehiculo->getMarca() ?> <?= $vehiculo->getModelo() ?></h1>
  <ul>
    <li><strong>ID:</strong> <?= $vehiculo->getId() ?></li>
    <li><strong>Marca:</strong> <?= $vehiculo->getMarca() ?></li>
    <li><strong>Modelo:</strong> <?= $vehiculo->getModelo() ?></li>
    <li><strong>Año:</strong> <?= $vehiculo->getAnio() ?></li>
    <li><strong>Tipo:</strong> <?= $vehiculo->getTipo() ?></li>

    <?php if ($vehiculo->getTipo() === 'coche'): ?> 
      <li><strong>Puertas:</strong> <?=  $vehiculo->getPuertas() ?></li>
    <?php elseif ($vehiculo->getTipo() === 'moto'): ?>
      <li><strong>Sidecar:</strong> <?= $vehiculo->getSidecar() ?  'Sí' : 'No' ?></li>
    <?php endif; ?>
  </ul>

<?php else: ?>
  <h1>Vehículo no encontrado</h1>
<?php endif; ?>

<a href="index.php">Volver</a>
</body>
</html>