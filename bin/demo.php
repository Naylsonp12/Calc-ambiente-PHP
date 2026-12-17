<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Calculadora;

$calculadora = new Calculadora();

echo '===== CALCULADORA =====' . PHP_EOL;
echo '1 - Soma' . PHP_EOL;
echo '2 - Subtração' . PHP_EOL;
echo '3 - Multiplicação' . PHP_EOL;
echo '4 - Divisão' . PHP_EOL;

echo PHP_EOL . 'Escolha uma operação: ';
$opcao = trim(fgets(STDIN) ?: '');

echo 'Digite o primeiro número: ';
$primeiroNumero = (float) trim(fgets(STDIN) ?: '');

echo 'Digite o segundo número: ';
$segundoNumero = (float) trim(fgets(STDIN) ?: '');

echo PHP_EOL;

switch ($opcao) {
    case '1':
        $resultado = $calculadora->somar($primeiroNumero, $segundoNumero);
        echo 'Resultado da soma: ' . $resultado . PHP_EOL;
        break;

    case '2':
        $resultado = $calculadora->subtrair($primeiroNumero, $segundoNumero);
        echo 'Resultado da subtração: ' . $resultado . PHP_EOL;
        break;

    case '3':
        $resultado = $calculadora->multiplicar($primeiroNumero, $segundoNumero);
        echo 'Resultado da multiplicação: ' . $resultado . PHP_EOL;
        break;

    case '4':
        if ($segundoNumero === 0.0) {
            echo 'Erro: não é possível dividir por zero.' . PHP_EOL;
            break;
        }

        $resultado = $calculadora->dividir($primeiroNumero, $segundoNumero);
        echo 'Resultado da divisão: ' . $resultado . PHP_EOL;
        break;

    default:
        echo 'Opção inválida!' . PHP_EOL;
        break;
}
