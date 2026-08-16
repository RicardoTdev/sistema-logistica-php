<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Veiculo;
use PDO;

class VeiculoRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function salvar(Veiculo $veiculo): int
    {
        $sql = "INSERT INTO veiculos (placa, modelo, marca, ano, ativo)
                VALUES (:placa, :modelo, :marca, :ano, :ativo)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'placa'  => $veiculo->getPlaca(),
            'modelo' => $veiculo->getModelo(),
            'marca'  => $veiculo->getMarca(),
            'ano'    => $veiculo->getAno(),
            'ativo'  => $veiculo->isAtivo() ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM veiculos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function listarTodos(): array
    {
        $sql = "SELECT * FROM veiculos ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}