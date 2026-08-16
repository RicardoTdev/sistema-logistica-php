<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\VeiculoMotorista;
use App\Repository\VeiculoMotoristaRepository;
use App\Service\VeiculoService;
use App\Service\MotoristaService;
use InvalidArgumentException;

class VeiculoMotoristaService
{
    public function __construct(
        private VeiculoMotoristaRepository $repository,
        private VeiculoService $veiculoService,
        private MotoristaService $motoristaService
    ) {
    }

    public function vincular(int $idVeiculo, int $idMotorista): int
    {
        if (!$this->veiculoService->verificarAtivo($idVeiculo)) {
            throw new InvalidArgumentException('Nao e possivel vincular: o veiculo esta inativo.');
        }

        if (!$this->motoristaService->verificarAtivo($idMotorista)) {
            throw new InvalidArgumentException('Nao e possivel vincular: o motorista esta inativo.');
        }

        if ($this->repository->motoristaTemVinculoAtivo($idMotorista)) {
            throw new InvalidArgumentException('Este motorista ja possui um vinculo ativo com outro veiculo.');
        }

        if ($this->repository->veiculoTemVinculoAtivo($idVeiculo)) {
            throw new InvalidArgumentException('Este veiculo ja possui um motorista vinculado.');
        }

        $vinculo = new VeiculoMotorista($idVeiculo, $idMotorista);

        return $this->repository->vincular($vinculo);
    }

    public function encerrarVinculo(int $id): bool
    {
        $encerrado = $this->repository->encerrarVinculo($id);

        if (!$encerrado) {
            throw new InvalidArgumentException('Vinculo nao encontrado ou ja encerrado.');
        }

        return true;
    }
    public function listarAtivos(): array
    {
        return $this->repository->listarAtivos();
    }

    public function listarHistorico(): array
    {
        return $this->repository->listarHistorico();
    }
}



