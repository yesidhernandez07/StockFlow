<?php

use PHPUnit\Framework\TestCase;

if (!defined('BASEPATH')) {
    define('BASEPATH', true);
}

if (!class_exists('CI_Controller')) {
    class CI_Controller
    {
        public $db;
    }
}
class MockDB
{
    public $categoriaValida = true;

    public function where($campo, $valor)
    {
        return $this;
    }

    public function count_all_results($tabla)
    {
        return $this->categoriaValida ? 1 : 0;
    }
}

require_once __DIR__ . '/../application/controllers/Productos.php';

class ProductosTest extends TestCase
{
    private function obtenerControlador()
    {
        $reflection = new ReflectionClass('Productos');

        $productos = $reflection->newInstanceWithoutConstructor();

        $productos->db = new MockDB();

        return $productos;
    }

    public function testValidarProductoConDatosValidos()
    {
        $productos = $this->obtenerControlador();

        $producto = [
            'id_empresa' => 1,
            'id_categoria' => 1,
            'nombre' => 'Martillo',
            'precio_venta' => 25000
        ];

        $resultado = $productos->validar_producto($producto);

        $this->assertNull($resultado);
    }

    public function testValidarProductoRechazaPrecioDeVentaCero()
{
    $productos = $this->obtenerControlador();

    $producto = [
        'id_empresa' => 1,
        'id_categoria' => 1,
        'nombre' => 'Martillo',
        'precio_venta' => 0
    ];

    $resultado = $productos->validar_producto($producto);

    $this->assertEquals(
        'El precio de venta debe ser mayor a cero.',
        $resultado
    );
}

public function testValidarProductoAceptaPrecioMinimoMayorQueCero()
{
    $productos = $this->obtenerControlador();

    $producto = [
        'id_empresa' => 1,
        'id_categoria' => 1,
        'nombre' => 'Tornillo',
        'precio_venta' => 0.01
    ];

    $resultado = $productos->validar_producto($producto);

    $this->assertNull($resultado);
}
}