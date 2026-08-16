<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Motorista;
use PDO;

class MotoristaRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function salvar(Motorista $motorista): int
    {
        $sql = "INSERT INTO motoristas (nome, cpf, ativo) VALUES (:nome, :cpf, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nome'  => $motorista->getNome(),
            'cpf'   => $motorista->getCpf(),
            'ativo' => $motorista->isAtivo() ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, Motorista $motorista): bool
    {
        $sql = "UPDATE motoristas SET nome = :nome, cpf = :cpf, ativo = :ativo WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nome'  => $motorista->getNome(),
            'cpf'   => $motorista->getCpf(),
            'ativo' => $motorista->isAtivo() ? 1 : 0,
            'id'    => $id,
        ]);
    }

    public function inativar(int $id): bool
    {
        $sql = "UPDATE motoristas SET ativo = 0 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function ativar(int $id): bool
    {
        $sql = "UPDATE motoristas SET ativo = 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM motoristas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM motoristas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function listarTodos(): array
    {
        $sql = "SELECT * FROM motoristas ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
