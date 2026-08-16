<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Repository\VeiculoMotoristaRepository;

try {
    $pdo = Connection::connect();

    $repository = new VeiculoMotoristaRepository($pdo);

    echo "=== TESTE DO REPOSITORY DE VEICULO/MOTORISTA ===\n\n";

    echo "Vinculos ativos atualmente:\n";

    $ativos = $repository->listarAtivos();

    if (empty($ativos)) {
        echo "Nenhum vinculo ativo encontrado.\n";
    } else {
        foreach ($ativos as $v) {
            echo "- ID {$v['id']} | Placa: {$v['placa']} | Modelo: {$v['modelo']} | Motorista: {$v['motorista']}\n";
        }
    }

    echo "\nTeste motoristaTemVinculoAtivo():\n";

    foreach ([1, 2, 3] as $idMotorista) {
        $resultado = $repository->motoristaTemVinculoAtivo($idMotorista);

        echo "Motorista ID {$idMotorista}: "
            . ($resultado ? 'possui vinculo ativo' : 'nao possui vinculo ativo')
            . "\n";
    }

    echo "\nTeste veiculoTemVinculoAtivo():\n";

    foreach ([1, 2] as $idVeiculo) {
        $resultado = $repository->veiculoTemVinculoAtivo($idVeiculo);

        echo "Veiculo ID {$idVeiculo}: "
            . ($resultado ? 'possui vinculo ativo' : 'nao possui vinculo ativo')
            . "\n";
    }

    echo "\nTeste concluido sem inserir novos registros.\n";

} catch (\PDOException $e) {
    echo 'Erro: ' . $e->getMessage() . PHP_EOL;
}
