<?php
/** Acceso a los datos: aquí viven las consultas SQL. */
class ProductoRepository
{
    public function __construct(private PDO $bd)
    {
    }

    /** @return Producto[] */
    public function listar(): array
    {
        $filas = $this->bd->query('SELECT id, nombre, precio FROM productos ORDER BY id')->fetchAll();
        $productos = [];
        foreach ($filas as $fila) {
            $productos[] = new Producto((int) $fila['id'], (string) $fila['nombre'], (float) $fila['precio']);
        }
        return $productos;
    }

    /**
     * Servidor y base de datos a los que estamos conectados.
     *
     * SELECT VERSION() funciona igual en MySQL y en PostgreSQL, pero averiguar el
     * nombre de la base de datos actual NO: MySQL usa la función DATABASE(), que
     * PostgreSQL no tiene (daría un error de SQL). Por eso preguntamos primero a PDO
     * con qué driver estamos hablando (PDO::ATTR_DRIVER_NAME) y elegimos la consulta
     * correcta para cada motor.
     */
    public function infoServidor(): array
    {
        $driver = $this->bd->getAttribute(PDO::ATTR_DRIVER_NAME);
        $sqlBase = $driver === 'pgsql' ? 'SELECT current_database()' : 'SELECT DATABASE()';

        return [
            'version' => (string) $this->bd->query('SELECT VERSION()')->fetchColumn(),
            'base' => (string) $this->bd->query($sqlBase)->fetchColumn(),
        ];
    }
}
