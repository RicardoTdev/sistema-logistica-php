<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Entity\Motorista;
use App\Repository\MotoristaRepository;

try {
    $pdo = Connection::connect();

    $repository = new MotoristaRepository($pdo);

    $motorista = new Motorista('Maria Souza', '98765432100');

    $id = $repository->salvar($motorista);
    echo "Motorista salvo com sucesso! ID: $id\n";

    echo "\nListando todos os motoristas:\n";
    $todos = $repository->listarTodos();

    foreach ($todos as $m) {
        echo "- {$m['id']} | {$m['nome']} | {$m['cpf']}\n";
    }
} catch (\PDOException $e) {
    echo 'Erro: ' . $e->getMessage();
}