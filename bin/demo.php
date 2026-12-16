<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Calculadora;

$calculadora = new Calculadora();

echo 'Soma: ' . $calculadora->somar(10, 5) . PHP_EOL;
echo 'Divisão: ' . $calculadora->dividir(10, 2) . PHP_EOL;
