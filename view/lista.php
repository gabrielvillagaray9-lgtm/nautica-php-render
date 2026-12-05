<?php /** @var Producto[] $productos */ /** @var array $info */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo · Náutica Bahía</title>
  <link rel="stylesheet" href="<?= e(Config::baseUrl()) ?>assets/estilos.css">
</head>
<body>
  <header>
    <h1>Náutica Bahía</h1>
    <p>Catálogo de alquiler</p>
  </header>

  <main>
    <?php if (count($productos) === 0): ?>
      <p class="vacio">Todavía no hay productos en el catálogo.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr><th>Producto</th><th class="num">Precio por día</th></tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $producto): ?>
            <tr>
              <td><?= e($producto->nombre) ?></td>
              <td class="num"><?= e(number_format($producto->precio, 2, ',', '.')) ?> €</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>

  <footer>
    Configuración leída de: <strong><?= e(Config::origen()) ?></strong><br>
    Servidor de base de datos: <strong><?= e($info['version']) ?></strong>
    · Base de datos: <strong><?= e($info['base']) ?></strong>
  </footer>
</body>
</html>
