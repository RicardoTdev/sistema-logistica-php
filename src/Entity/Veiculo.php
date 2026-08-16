<?php

declare(strict_types=1);

namespace App\Entity;

use InvalidArgumentException;

class Veiculo
{
    private ?int $id = null;

    private string $placa;

    private string $modelo;

    private string $marca;

    private int $ano;

    private bool $ativo;

    public function __construct(
        string $placa,
        string $modelo,
        string $marca,
        int $ano
    ) {
        $this->validarPlaca($placa);
        $this->validarModelo($modelo);
        $this->validarMarca($marca);
        $this->validarAno($ano);

        $this->placa = strtoupper(trim($placa));
        $this->modelo = trim($modelo);
        $this->marca = trim($marca);
        $this->ano = $ano;
        $this->ativo = true;
    }

    private function validarPlaca(string $placa): void
    {
        $placa = trim($placa);

        if ($placa === '') {
            throw new InvalidArgumentException('A placa não pode estar vazia.');
        }

        // Aceita placa antiga (ABC1234) ou Mercosul (ABC1D23)
        if (!preg_match('/^[A-Za-z]{3}\d[A-Za-z0-9]\d{2}$/', $placa)) {
            throw new InvalidArgumentException('Placa inválida. Use o formato ABC1234 ou ABC1D23.');
        }
    }

    private function validarModelo(string $modelo): void
    {
        if (trim($modelo) === '') {
            throw new InvalidArgumentException('O modelo não pode estar vazio.');
        }
    }

    private function validarMarca(string $marca): void
    {
        if (trim($marca) === '') {
            throw new InvalidArgumentException('A marca não pode estar vazia.');
        }
    }

    private function validarAno(int $ano): void
    {
        $anoAtual = (int) date('Y');

        if ($ano < 1950 || $ano > $anoAtual + 1) {
            throw new InvalidArgumentException("Ano inválido. Deve estar entre 1950 e " . ($anoAtual + 1) . ".");
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getAno(): int
    {
        return $this->ano;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function inativar(): void
    {
        $this->ativo = false;
    }

    public function ativar(): void
    {
        $this->ativo = true;
    }
}