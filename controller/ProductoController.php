<?php
/** Recibe la petición, pide los datos al repositorio y elige la vista. */
class ProductoController
{
    public function __construct(private ProductoRepository $repositorio)
    {
    }

    public function listar(): void
    {
        $productos = $this->repositorio->listar();
        $info = $this->repositorio->infoServidor();
        require __DIR__ . '/../view/lista.php';
    }
}
