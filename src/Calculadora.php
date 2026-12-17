<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

final class Calculadora
{
    public function somar(float $primeiroValor, float $segundoValor): float
    {
        return $primeiroValor + $segundoValor;
    }

    public function subtrair(float $primeiroValor, float $segundoValor): float
    {
        return $primeiroValor - $segundoValor;
    }

    public function multiplicar(float $primeiroValor, float $segundoValor): float
    {
        return $primeiroValor * $segundoValor;
    }

    public function dividir(float $dividendo, float $divisor): float
    {
        if ($divisor === 0.0) {
            throw new InvalidArgumentException('O divisor não pode ser zero.');
        }

        return $dividendo / $divisor;
    }
}
