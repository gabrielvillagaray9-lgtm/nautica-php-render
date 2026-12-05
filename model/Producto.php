<?php
/** Un producto del catálogo de Náutica Bahía. */
class Producto
{
    public function __construct(
        public int $id,
        public string $nombre,
        public float $precio
    ) {
    }
}
