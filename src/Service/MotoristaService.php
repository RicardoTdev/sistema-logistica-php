<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Motorista;
use App\Repository\MotoristaRepository;
use InvalidArgumentException;

class MotoristaService
{
    public function __construct(private MotoristaRepository $repository)
    {
    }

    public function cadastrar(Motorista $motorista): int
    {
        return $this->repository->salvar($motorista);
    }

    public function atualizar(int $id, Motorista $motorista): bool
    {
        return $this->repository->atualizar($id, $motorista);
    }

    public function inativar(int $id): bool
    {
        $motorista = $this->repository->buscarPorId($id);

        if ($motorista === null) {
            throw new InvalidArgumentException('Motorista nao encontrado.');
        }

        return $this->repository->inativar($id);
    }

    public function ativar(int $id): bool
    {
        return $this->repository->ativar($id);
    }

    public function listarTodos(): array
    {
        return $this->repository->listarTodos();
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->repository->buscarPorId($id);
    }

    public function verificarAtivo(int $id): bool
    {
        $motorista = $this->repository->buscarPorId($id);

        if ($motorista === null) {
            throw new InvalidArgumentException('Motorista nao encontrado.');
        }

        return (bool) $motorista['ativo'];
    }
}
