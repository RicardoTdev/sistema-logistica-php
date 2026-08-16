<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Entity\VeiculoMotorista;
use App\Repository\VeiculoMotoristaRepository;

try {
    $pdo = Connection::connect();

    $repository = new VeiculoMotoristaRepository($pdo);

    $vinculo = new VeiculoMotorista(2, 1);

    $id = $repository->vincular($vinculo);
    echo "Vínculo criado com sucesso! ID: $id\n";

    echo "\nListando vínculos ativos:\n";
    $ativos = $repository->listarAtivos();

    foreach ($ativos as $v) {
        echo "- Vínculo {$v['id']} | Placa: {$v['placa']} | Modelo: {$v['modelo']} | Motorista: {$v['motorista']}\n";
    }
} catch (\PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
}