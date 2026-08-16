<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Entity\Veiculo;
use App\Entity\Motorista;

echo "Testando placa vazia:\n";
try {
    new Veiculo('', 'Onix', 'Chevrolet', 2022);
} catch (\InvalidArgumentException $e) {
    echo "Bloqueado corretamente: " . $e->getMessage() . "\n";
}

echo "\nTestando placa com formato errado:\n";
try {
    new Veiculo('12345', 'Onix', 'Chevrolet', 2022);
} catch (\InvalidArgumentException $e) {
    echo "Bloqueado corretamente: " . $e->getMessage() . "\n";
}

echo "\nTestando ano inválido:\n";
try {
    new Veiculo('ABC1234', 'Onix', 'Chevrolet', 1800);
} catch (\InvalidArgumentException $e) {
    echo "Bloqueado corretamente: " . $e->getMessage() . "\n";
}

echo "\nTestando CPF com menos de 11 dígitos:\n";
try {
    new Motorista('Teste', '123');
} catch (\InvalidArgumentException $e) {
    echo "Bloqueado corretamente: " . $e->getMessage() . "\n";
}

echo "\nTestando dados válidos (não deve dar erro):\n";
$veiculo = new Veiculo('XYZ9876', 'Civic', 'Honda', 2023);
echo "Veículo criado: {$veiculo->getPlaca()}\n";