<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Veiculo;
use App\Repository\VeiculoRepository;
use App\Repository\VeiculoMotoristaRepository;
use InvalidArgumentException;

class VeiculoService
{
    public function __construct(
        private VeiculoRepository $repository,
        private VeiculoMotoristaRepository $veiculoMotoristaRepository
    )
    {
    }

    public function cadastrar(Veiculo $veiculo): int
    {
        if ($this->repository->existePlaca($veiculo->getPlaca())) {
            throw new InvalidArgumentException('Esta placa ja esta cadastrada.');
        }

        return $this->repository->salvar($veiculo);
    }

    public function atualizar(int $id, Veiculo $veiculo): bool
    {
        if ($this->repository->buscarPorId($id) === null) {
            throw new InvalidArgumentException('Veiculo nao encontrado.');
        }

        if ($this->repository->existePlaca($veiculo->getPlaca(), $id)) {
            throw new InvalidArgumentException('Esta placa ja esta cadastrada em outro veiculo.');
        }

        return $this->repository->atualizar($id, $veiculo);
    }

    public function inativar(int $id): bool
    {
        $veiculo = $this->repository->buscarPorId($id);

        if ($veiculo === null) {
            throw new InvalidArgumentException('Veiculo nao encontrado.');
        }
        return $this->repository->inativar($id);
    }

    public function ativar(int $id): bool
    {
        return $this->repository->ativar($id);
    }

    public function excluir(int $id): bool
    {
        $veiculo = $this->repository->buscarPorId($id);

        if ($veiculo === null) {
            throw new InvalidArgumentException('Veiculo nao encontrado.');
        }

        if ($this->veiculoMotoristaRepository->veiculoTemHistorico($id)) {
            throw new InvalidArgumentException(
                'Nao e possivel excluir um veiculo que possui historico de vinculos.'
            );
        }

        return $this->repository->excluir($id);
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
        $veiculo = $this->repository->buscarPorId($id);

        if ($veiculo === null) {
            throw new InvalidArgumentException('Veiculo nao encontrado.');
        }

        return (bool) $veiculo['ativo'];
    }
}




