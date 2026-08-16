# Sistema de Logistica

Sistema web para gestao de veiculos, motoristas e o vinculo entre eles, desenvolvido em PHP com Programacao Orientada a Objetos.

## Tecnologias

- PHP 8.2
- MySQL (XAMPP)
- PDO com Prepared Statements
- Composer (autoload PSR-4)

## Estrutura do projeto

src/
  Database/
    Connection.php       -> conexao PDO com o banco
  Entity/
    Veiculo.php           -> entidade com validacao de dados
    Motorista.php         -> entidade com validacao de dados
    VeiculoMotorista.php  -> entidade do vinculo
  Repository/
    VeiculoRepository.php
    MotoristaRepository.php
    VeiculoMotoristaRepository.php
index.php                 -> interface web (cadastro e listagem)
style.css

## Funcionalidades

- Cadastro de veiculos (placa, modelo, marca, ano)
- Cadastro de motoristas (nome, CPF)
- Vinculo entre veiculo e motorista
- Listagem de veiculos, motoristas e vinculos ativos
- Validacao de dados nas entidades (placa, CPF, ano)
- Protecao contra SQL Injection (Prepared Statements) e XSS (htmlspecialchars)

## Banco de dados

3 tabelas relacionadas por chave estrangeira:

- veiculos (placa UNIQUE)
- motoristas (cpf UNIQUE)
- veiculo_motorista (relacionamento N:N, com FK para as duas tabelas acima)

## Como rodar o projeto

1. Clone o repositorio dentro da pasta htdocs do XAMPP
2. Rode composer install para gerar a pasta vendor/
3. Crie o banco logistica no MySQL e as tabelas (veiculos, motoristas, veiculo_motorista)
4. Inicie o Apache e o MySQL no XAMPP
5. Acesse http://localhost/sistema-logistica-php/

## Autor

Henrique Torres
