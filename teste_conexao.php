<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Entity/Database/Connection.php';
require_once __DIR__ . '/src/Entity/Veiculo.php';
require_once __DIR__ . '/src/Repository/VeiculoRepository.php';

use App\Database\Connection;
use App\Entity\Veiculo;
use App\Repository\VeiculoRepository;

try {
    $pdo = Connection::connect();

    $repository = new VeiculoRepository($pdo);

    $veiculo = new Veiculo('TST1A23', 'Onix', 'Chevrolet', 2022);

    $id = $repository->salvar($veiculo);
    echo "Veículo salvo com sucesso! ID: $id\n";

    echo "\nListando todos os veículos:\n";
    $todos = $repository->listarTodos();

    foreach ($todos as $v) {
        echo "- {$v['id']} | {$v['placa']} | {$v['modelo']} | {$v['marca']} | {$v['ano']}\n";
    }
} catch (\PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
}