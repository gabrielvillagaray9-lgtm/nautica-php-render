<?php
declare(strict_types=1);

/** Punto de entrada: todas las peticiones pasan por aquí. */
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/model/Producto.php';
require_once __DIR__ . '/repository/ProductoRepository.php';
require_once __DIR__ . '/controller/ProductoController.php';

/** Escapa un texto para mostrarlo en HTML de forma segura. */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

try {
    $pdo = Database::connect(Config::load());
    (new ProductoController(new ProductoRepository($pdo)))->listar();
} catch (PDOException $e) {
    http_response_code(503);
    require __DIR__ . '/view/error.php';
}
