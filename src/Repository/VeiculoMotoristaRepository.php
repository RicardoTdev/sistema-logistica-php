<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\VeiculoMotorista;
use PDO;

class VeiculoMotoristaRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function vincular(VeiculoMotorista $vinculo): int
    {
        $sql = "INSERT INTO veiculo_motorista
                (veiculo_id, motorista_id, data_inicio)
                VALUES
                (:veiculo_id, :motorista_id, CURRENT_TIMESTAMP)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'veiculo_id'   => $vinculo->getIdVeiculo(),
            'motorista_id' => $vinculo->getIdMotorista(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function encerrarVinculo(int $id): bool
    {
        $sql = "UPDATE veiculo_motorista
                SET data_fim = CURRENT_TIMESTAMP
                WHERE id = :id
                AND data_fim IS NULL";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM veiculo_motorista WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }

    public function motoristaTemVinculoAtivo(int $idMotorista): bool
    {
        $sql = "SELECT COUNT(*)
                FROM veiculo_motorista
                WHERE motorista_id = :motorista_id
                AND data_fim IS NULL";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'motorista_id' => $idMotorista
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }


    public function veiculoTemHistorico(int $idVeiculo): bool
    {
        $sql = "SELECT COUNT(*)
                FROM veiculo_motorista
                WHERE veiculo_id = :veiculo_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'veiculo_id' => $idVeiculo
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
    public function veiculoTemVinculoAtivo(int $idVeiculo): bool
    {
        $sql = "SELECT COUNT(*)
                FROM veiculo_motorista
                WHERE veiculo_id = :veiculo_id
                AND data_fim IS NULL";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'veiculo_id' => $idVeiculo
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
    public function listarAtivos(): array
    {
        $sql = "SELECT
                    vm.id,
                    v.placa,
                    v.modelo,
                    m.nome AS motorista,
                    vm.data_inicio
                FROM veiculo_motorista vm
                INNER JOIN veiculos v
                    ON v.id = vm.veiculo_id
                INNER JOIN motoristas m
                    ON m.id = vm.motorista_id
                WHERE vm.data_fim IS NULL
                ORDER BY vm.data_inicio DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarHistorico(): array
    {
        $sql = "SELECT
                    vm.id,
                    v.placa,
                    v.modelo,
                    m.nome AS motorista,
                    vm.data_inicio,
                    vm.data_fim
                FROM veiculo_motorista vm
                INNER JOIN veiculos v
                    ON v.id = vm.veiculo_id
                INNER JOIN motoristas m
                    ON m.id = vm.motorista_id
                ORDER BY vm.data_inicio DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}



