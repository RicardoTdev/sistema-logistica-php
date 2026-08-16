# Sistema de Logistica

Sistema web para gestao de veiculos, motoristas e vinculos entre eles, desenvolvido em PHP com Programacao Orientada a Objetos.

## Tecnologias

- PHP 8.2
- MySQL
- XAMPP
- PDO com Prepared Statements
- Composer
- Autoload PSR-4

## Arquitetura

O projeto utiliza uma separacao em camadas:

- Entity: representa as entidades do sistema e realiza validacoes dos dados.
- Repository: responsavel pelo acesso e persistencia dos dados no banco utilizando PDO.
- Service: concentra as regras de negocio do sistema.
- Database: responsavel pela conexao com o banco de dados.
- index.php: interface web e processamento das requisicoes.

O autoload das classes e realizado pelo Composer utilizando PSR-4.

## Estrutura do projeto

```text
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
composer.json
Funcionalidades
Veiculos
Cadastro de veiculos
Listagem de veiculos
Edicao de veiculos
Ativacao e inativacao de veiculos
Validacao de placa
Validacao de modelo e marca
Validacao do ano
Motoristas
Cadastro de motoristas
Listagem de motoristas
Edicao de motoristas
Ativacao e inativacao de motoristas
Validacao de nome
Validacao de CPF
Vinculos
Vincular veiculo a motorista
Listar vinculos ativos
Encerrar vinculos
Historico de vinculos
Impedir motorista com vinculo ativo de receber outro veiculo
Impedir veiculo com vinculo ativo de receber outro motorista
Somente veiculos e motoristas ativos podem ser vinculados
Regras de negocio

As principais regras de negocio ficam concentradas na camada Service.

Um motorista nao pode possuir dois vinculos ativos simultaneamente.
Um veiculo nao pode possuir dois motoristas ativos simultaneamente.
Veiculos e motoristas inativos nao podem participar de novos vinculos.
Um vinculo encerrado nao e excluido do banco de dados.
Ao encerrar um vinculo, a data de encerramento e registrada para preservar o historico.
Validacoes
Placa

Sao aceitos os formatos:

ABC1234
ABC1D23
CPF

O CPF deve conter 11 digitos.

Ano

O ano do veiculo deve estar entre 1950 e 2027.

Banco de dados

O arquivo database.sql contem a estrutura necessaria para criar o banco logistica e as tabelas:

veiculos
motoristas
veiculo_motorista

As tabelas utilizam:

Chaves primarias
Chaves estrangeiras
Restricao UNIQUE para placa
Restricao UNIQUE para CPF
Campos para controle de vinculos e historico
Seguranca

O projeto utiliza:

PDO com Prepared Statements para acesso ao banco
htmlspecialchars() para exibicao segura de dados no HTML
Validacao dos dados antes da persistencia
Separacao entre Entity, Repository e Service
Como instalar
Coloque o projeto dentro da pasta htdocs do XAMPP.
Entre na pasta do projeto pelo terminal.
Execute composer install.
Crie o banco de dados utilizando o arquivo database.sql.
Inicie o Apache e o MySQL pelo XAMPP.
Acesse o projeto pelo navegador.
Testes

O projeto possui scripts PHP para testar:

Validacao de dados
Conexao com o banco
Repository de veiculos
Repository de motoristas
Repository de vinculos

Execute:

php teste_validacao.php
php teste_conexao.php
php teste_motorista_repository.php
php teste_veiculo_repository.php
php teste_veiculo_motorista_repository.php
Repositorio

https://github.com/RicardoTdev/sistema-logistica-php

Autor

Henrique Torres
