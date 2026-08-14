<?php

use PHPUnit\Framework\TestCase;

define('BASEPATH', true);

class CI_Controller
{
}

require_once __DIR__ . '/../application/controllers/Ventas.php';

class VentasTest extends TestCase
{
    private function obtenerControlador()
    {
        $reflection = new ReflectionClass('Ventas');

        return $reflection->newInstanceWithoutConstructor();
    }

    public function testNormalizarTotalCalculaElTotalCuandoEsCero()

    {
        $ventas = $this->obtenerControlador();

        $venta = (object) [
            'total' => 0
        ];

        $detalles = [
            (object) ['subtotal' => 10000],
            (object) ['subtotal' => 5000]
        ];

        $ventas->normalizar_total($venta, $detalles);

        $this->assertEquals(15000, $venta->total);
    }

    public function testNormalizarTotalNoModificaUnaVentaConTotalExistente()
{
    $ventas = $this->obtenerControlador();

    $venta = (object) [
        'total' => 20000
    ];

    $detalles = [
        (object) ['subtotal' => 10000],
        (object) ['subtotal' => 5000]
    ];

    $ventas->normalizar_total($venta, $detalles);

    $this->assertEquals(20000, $venta->total);
}

public function testNormalizarTotalConUnSoloDetalle()
{
    $ventas = $this->obtenerControlador();

    $venta = (object) [
        'total' => 0
    ];

    $detalles = [
        (object) ['subtotal' => 10000]
    ];

    $ventas->normalizar_total($venta, $detalles);

    $this->assertEquals(10000, $venta->total);
}
}