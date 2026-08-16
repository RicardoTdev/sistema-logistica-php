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
        $sql = "INSERT INTO veiculo_motorista (id_veiculo, id_motorista, ativo)
                VALUES (:id_veiculo, :id_motorista, :ativo)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_veiculo'   => $vinculo->getIdVeiculo(),
            'id_motorista' => $vinculo->getIdMotorista(),
            'ativo'        => $vinculo->isAtivo() ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function encerrarVinculo(int $id): bool
    {
        $sql = "UPDATE veiculo_motorista SET ativo = 0 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM veiculo_motorista WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    public function listarAtivos(): array
    {
        $sql = "SELECT vm.id, v.placa, v.modelo, m.nome AS motorista
                FROM veiculo_motorista vm
                INNER JOIN veiculos v ON v.id = vm.id_veiculo
                INNER JOIN motoristas m ON m.id = vm.id_motorista
                WHERE vm.ativo = 1";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
