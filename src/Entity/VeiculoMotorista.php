<?php

declare(strict_types=1);

namespace App\Entity;

class VeiculoMotorista
{
    private ?int $id = null;

    private int $idVeiculo;

    private int $idMotorista;

    private bool $ativo;

    public function __construct(
        int $idVeiculo,
        int $idMotorista
    ) {
        $this->idVeiculo = $idVeiculo;
        $this->idMotorista = $idMotorista;
        $this->ativo = true;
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

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function encerrar(): void
    {
        $this->ativo = false;
    }
}