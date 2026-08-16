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
        $sql = "INSERT INTO veiculos (placa, modelo, marca, ano, ativo) VALUES (:placa, :modelo, :marca, :ano, :ativo)";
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

    public function existePlaca(string $placa, ?int $idIgnorar = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM veiculos
                WHERE placa = :placa";

        if ($idIgnorar !== null) {
            $sql .= " AND id <> :id";
        }

        $stmt = $this->pdo->prepare($sql);

        $parametros = [
            'placa' => $placa
        ];

        if ($idIgnorar !== null) {
            $parametros['id'] = $idIgnorar;
        }

        $stmt->execute($parametros);

        return (int) $stmt->fetchColumn() > 0;
    }
    public function atualizar(int $id, Veiculo $veiculo): bool
    {
        $sql = "UPDATE veiculos SET placa = :placa, modelo = :modelo, marca = :marca, ano = :ano, ativo = :ativo WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'placa'  => $veiculo->getPlaca(),
            'modelo' => $veiculo->getModelo(),
            'marca'  => $veiculo->getMarca(),
            'ano'    => $veiculo->getAno(),
            'ativo'  => $veiculo->isAtivo() ? 1 : 0,
            'id'     => $id,
        ]);
    }

    public function inativar(int $id): bool
    {
        $sql = "UPDATE veiculos SET ativo = 0 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function ativar(int $id): bool
    {
        $sql = "UPDATE veiculos SET ativo = 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM veiculos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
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

