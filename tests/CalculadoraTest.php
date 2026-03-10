<?php

use PHPUnit\Framework\TestCase;
use App\Calculadora;

class CalculadoraTest extends TestCase
{
    public function testSomar()
    {
        $calc = new Calculadora();

        $resultado = $calc->somar(2, 3);

        $this->assertEquals(5, $resultado);
    }
}
