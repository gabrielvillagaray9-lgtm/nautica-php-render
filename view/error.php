<?php /** @var PDOException $e */ ?>
<?php
// errorInfo es un array [SQLSTATE, código nativo del driver, mensaje del driver].
// MySQL identifica sus errores con un código numérico (1045, 1049...); PostgreSQL
// usa un código SQLSTATE de 5 caracteres (28P01, 3D000...). Mostramos los dos y
// explicamos ambos juegos de códigos, porque esta app puede fallar conectando
// con el MySQL local (parte A) o con el PostgreSQL de Render (parte B).
$sqlstate = (string) ($e->errorInfo[0] ?? $e->getCode());
$codigoNativo = $e->errorInfo[1] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sin conexión · Náutica Bahía</title>
  <link rel="stylesheet" href="<?= e(Config::baseUrl()) ?>assets/estilos.css">
</head>
<body>
  <header>
    <h1>Náutica Bahía</h1>
  </header>
  <main>
    <p class="aviso">No se puede conectar con la base de datos.</p>
    <p>Configuración leída de: <strong><?= e(Config::origen()) ?></strong></p>
    <p>
      SQLSTATE: <strong><?= e($sqlstate) ?></strong>
      <?php if ($codigoNativo !== null): ?>
        · Código nativo del driver: <strong><?= e((string) $codigoNativo) ?></strong>
      <?php endif; ?>
    </p>
    <p>Causas más frecuentes, según el motor con el que estés trabajando:</p>
    <ul>
      <li><strong>MySQL (parte A, en local):</strong></li>
      <li><strong>1045</strong>: usuario o contraseña rechazados, o el usuario no tiene permiso desde esta dirección IP.</li>
      <li><strong>1049</strong> o <strong>1044</strong>: la base de datos indicada no existe, o el usuario no tiene permiso sobre ella.</li>
      <li><strong>2002</strong>: no se encuentra el servidor (nombre o puerto incorrectos, o un cortafuegos lo impide).</li>
      <li><strong>PostgreSQL (parte B, Render en la nube):</strong></li>
      <li><strong>28P01</strong>: usuario o contraseña rechazados (equivalente al 1045 de MySQL).</li>
      <li><strong>3D000</strong>: la base de datos indicada no existe, o el nombre está mal escrito (equivalente al 1049/1044 de MySQL).</li>
      <li><strong>08006</strong> u <strong>08001</strong>: no se puede establecer la conexión (host, puerto o red incorrectos; equivalente al 2002 de MySQL).</li>
    </ul>
    <p>
      Si estás usando el plan gratuito de PostgreSQL de Render, recuerda que ese servicio
      <strong>se elimina automáticamente a los 30 días</strong> de creado: si antes funcionaba y
      ahora da un error de conexión (08006/08001), puede que la base de datos ya no exista y
      haya que crear una nueva.
    </p>
    <p>Mensaje completo (solo para el laboratorio; en producción no se muestra al público):</p>
    <pre><?= e($e->getMessage()) ?></pre>
  </main>
</body>
</html>
