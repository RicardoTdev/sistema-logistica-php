# Sistema de Logistica

Sistema web para gestao de veiculos, motoristas e vinculos entre eles, desenvolvido em PHP com Programacao Orientada a Objetos.

## Tecnologias

- PHP 8.2
- MySQL
- XAMPP
- PDO com Prepared Statements
- Composer
- Autoload PSR-4

## Estrutura do projeto

src/
├── Database/
│   └── Connection.php
├── Entity/
│   ├── Veiculo.php
│   ├── Motorista.php
│   └── VeiculoMotorista.php
├── Repository/
│   ├── VeiculoRepository.php
│   ├── MotoristaRepository.php
│   └── VeiculoMotoristaRepository.php
└── Service/
    ├── VeiculoService.php
    ├── MotoristaService.php
    └── VeiculoMotoristaService.php

index.php
database.sql
style.css

## Funcionalidades

### Veiculos

- Cadastro de veiculos
- Listagem de veiculos
- Edicao de veiculos
- Ativacao e inativacao de veiculos
- Validacao de placa
- Validacao de modelo e marca
- Validacao do ano

### Motoristas

- Cadastro de motoristas
- Listagem de motoristas
- Edicao de motoristas
- Ativacao e inativacao de motoristas
- Validacao de nome
- Validacao de CPF

### Vinculos

- Vincular veiculo a motorista
- Listar vinculos ativos
- Encerrar vinculos
- Historico de vinculos
- Impedir motorista com vinculo ativo de receber outro veiculo
- Impedir veiculo com vinculo ativo de receber outro motorista
- Somente veiculos e motoristas ativos podem ser vinculados

## Regras de negocio

As regras de negocio ficam concentradas na camada Service.

Um motorista nao pode possuir dois vinculos ativos simultaneamente.

Um veiculo nao pode possuir dois motoristas ativos simultaneamente.

Quando um vinculo e encerrado, ele nao e excluido do banco de dados. A data de encerramento e registrada para manter o historico.

Veiculos e motoristas inativos nao podem participar de novos vinculos.

## Validacoes

### Placa

Sao aceitos os formatos:

- ABC1234
- ABC1D23

### CPF

O CPF deve conter 11 digitos.

### Ano

O ano do veiculo deve estar entre 1950 e 2027.

## Banco de dados

O arquivo database.sql contem a estrutura necessaria para criar o banco logistica e as tabelas:

- veiculos
- motoristas
- veiculo_motorista

As tabelas possuem chaves primarias, chaves estrangeiras e restricoes de unicidade para placa e CPF.

## Seguranca

- PDO com Prepared Statements para acesso ao banco
- htmlspecialchars() para exibicao de dados na pagina
- Validacao dos dados antes da persistencia
- Separacao entre Entity, Repository e Service

## Como instalar

1. Coloque o projeto dentro da pasta htdocs do XAMPP.
2. Entre na pasta do projeto pelo terminal.
3. Execute composer install.
4. Crie o banco utilizando o arquivo database.sql.
5. Inicie Apache e MySQL pelo XAMPP.
6. Acesse o projeto pelo navegador.

## Testes

O projeto possui testes para:

- Validacao de dados
- Conexao com o banco
- Repository de veiculos
- Repository de motoristas
- Repository de vinculos

Comandos:

php teste_validacao.php
php teste_conexao.php
php teste_motorista_repository.php
php teste_veiculo_repository.php
php teste_veiculo_motorista_repository.php

## Autor

Henrique Torres
