<?php

declare(strict_types=1);

namespace App\Entity;

use InvalidArgumentException;

class Motorista
{
    private ?int $id = null;

    private string $nome;

    private string $cpf;

    private bool $ativo;

    public function __construct(
        string $nome,
        string $cpf
    ) {
        $this->validarNome($nome);
        $this->validarCpf($cpf);

        $this->nome = trim($nome);
        $this->cpf = preg_replace('/\D/', '', $cpf);
        $this->ativo = true;
    }

    private function validarNome(string $nome): void
    {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('O nome não pode estar vazio.');
        }
    }

    private function validarCpf(string $cpf): void
    {
        $cpfLimpo = preg_replace('/\D/', '', $cpf);

        if (strlen($cpfLimpo) !== 11) {
            throw new InvalidArgumentException('CPF inválido. Deve conter 11 dígitos.');
        }

        // Rejeita CPFs com todos os dígitos iguais (ex: 11111111111), inválidos por definição
        if (preg_match('/^(\d)\1{10}$/', $cpfLimpo)) {
            throw new InvalidArgumentException('CPF inválido.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function ativar(): void
    {
        $this->ativo = true;
    }

    public function inativar(): void
    {
        $this->ativo = false;
    }
}