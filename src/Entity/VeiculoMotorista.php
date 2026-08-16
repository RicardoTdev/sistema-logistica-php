<?php

declare(strict_types=1);

namespace App\Entity;

class VeiculoMotorista
{
    private ?int $id = null;

    private int $idVeiculo;

    private int $idMotorista;

    private ?\DateTimeImmutable $dataInicio = null;

    private ?\DateTimeImmutable $dataFim = null;

    public function __construct(
        int $idVeiculo,
        int $idMotorista
    ) {
        $this->idVeiculo = $idVeiculo;
        $this->idMotorista = $idMotorista;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdVeiculo(): int
    {
        return $this->idVeiculo;
    }

    public function getIdMotorista(): int
    {
        return $this->idMotorista;
    }

    public function getDataInicio(): ?\DateTimeImmutable
    {
        return $this->dataInicio;
    }

    public function getDataFim(): ?\DateTimeImmutable
    {
        return $this->dataFim;
    }

    public function estaAtivo(): bool
    {
        return $this->dataFim === null;
    }

    public function encerrar(): void
    {
        $this->dataFim = new \DateTimeImmutable();
    }
}
