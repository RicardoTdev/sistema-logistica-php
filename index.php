<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Entity\Veiculo;
use App\Entity\Motorista;
use App\Repository\VeiculoRepository;
use App\Repository\MotoristaRepository;
use App\Repository\VeiculoMotoristaRepository;
use App\Service\VeiculoService;
use App\Service\MotoristaService;
use App\Service\VeiculoMotoristaService;

$pdo = Connection::connect();

$veiculoRepo = new VeiculoRepository($pdo);
$motoristaRepo = new MotoristaRepository($pdo);
$vinculoRepo = new VeiculoMotoristaRepository($pdo);

$veiculoService = new VeiculoService($veiculoRepo, $vinculoRepo);
$motoristaService = new MotoristaService($motoristaRepo);
$vinculoService = new VeiculoMotoristaService($vinculoRepo, $veiculoService, $motoristaService);

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_veiculo') {
            $veiculo = new Veiculo($_POST['placa'], $_POST['modelo'], $_POST['marca'], (int) $_POST['ano']);
            $veiculoService->cadastrar($veiculo);
            $mensagem = 'Veiculo cadastrado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_motorista') {
            $motorista = new Motorista($_POST['nome'], $_POST['cpf']);
            $motoristaService->cadastrar($motorista);
            $mensagem = 'Motorista cadastrado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'vincular') {
            $vinculoService->vincular((int) $_POST['id_veiculo'], (int) $_POST['id_motorista']);
            $mensagem = 'Vinculo criado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar_veiculo') {
            $veiculo = new Veiculo(
                $_POST['placa'],
                $_POST['modelo'],
                $_POST['marca'],
                (int) $_POST['ano']
            );

            $veiculoService->atualizar((int) $_POST['id'], $veiculo);
            $mensagem = 'Veiculo atualizado com sucesso!';
        }
        if (isset($_POST['acao']) && $_POST['acao'] === 'inativar_veiculo') {
            $veiculoService->inativar((int) $_POST['id']);
            $mensagem = 'Veiculo inativado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'ativar_veiculo') {
            $veiculoService->ativar((int) $_POST['id']);
            $mensagem = 'Veiculo ativado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'inativar_motorista') {
            $motoristaService->inativar((int) $_POST['id']);
            $mensagem = 'Motorista inativado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'ativar_motorista') {
            $motoristaService->ativar((int) $_POST['id']);
            $mensagem = 'Motorista ativado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'encerrar_vinculo') {
            $vinculoService->encerrarVinculo((int) $_POST['id']);
            $mensagem = 'Vinculo encerrado com sucesso!';
        }
    } catch (\InvalidArgumentException $e) {
        $mensagem = 'Erro de validacao: ' . $e->getMessage();
    } catch (\PDOException $e) {
        $mensagem = 'Erro no banco de dados: ' . $e->getMessage();
    }
}

$veiculos = $veiculoService->listarTodos();
$motoristas = $motoristaService->listarTodos();
$vinculosAtivos = $vinculoService->listarAtivos();
$historico = $vinculoService->listarHistorico();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Logistica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Sistema de Logistica</h1>

    <?php if ($mensagem): ?>
        <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <section>
        <h2>Cadastrar Veiculo</h2>
        <form method="post">
            <input type="hidden" name="acao" value="cadastrar_veiculo">
            <input type="text" name="placa" placeholder="Placa (ABC1234)" required>
            <input type="text" name="modelo" placeholder="Modelo" required>
            <input type="text" name="marca" placeholder="Marca" required>
            <input type="number" name="ano" placeholder="Ano" required>
            <button type="submit">Cadastrar</button>
        </form>
    </section>

    <section>
        <h2>Cadastrar Motorista</h2>
        <form method="post">
            <input type="hidden" name="acao" value="cadastrar_motorista">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="cpf" placeholder="CPF (somente numeros)" required>
            <button type="submit">Cadastrar</button>
        </form>
    </section>

    <section>
        <h2>Vincular Veiculo a Motorista</h2>
        <form method="post">
            <input type="hidden" name="acao" value="vincular">
            <select name="id_veiculo" required>
                <option value="">Selecione o veiculo</option>
                <?php foreach ($veiculos as $v): ?>
                    <?php if ((int) $v['ativo'] === 1): ?>
                        <option value="<?= $v['id'] ?>">
                            <?= htmlspecialchars($v['placa']) ?> -
                            <?= htmlspecialchars($v['modelo']) ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
            <select name="id_motorista" required>
                <option value="">Selecione o motorista</option>
                <?php foreach ($motoristas as $m): ?>
                    <?php if ((int) $m['ativo'] === 1): ?>
                        <option value="<?= $m['id'] ?>">
                            <?= htmlspecialchars($m['nome']) ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
            <button type="submit">Vincular</button>
        </form>
        <p class="dica">
            Somente veiculos e motoristas ativos aparecem aqui.
            Um motorista com vinculo ativo nao pode ser vinculado novamente
            ate o vinculo atual ser encerrado.
        </p>
</section><section>
    <h2>Veiculos Cadastrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Placa</th>
            <th>Modelo</th>
            <th>Marca</th>
            <th>Ano</th>
            <th>Status</th>
            <th>Acao</th>
        </tr>

        <?php foreach ($veiculos as $v): ?>

        <tr>
            <td><?= $v['id'] ?></td>

            <td>
                <?= htmlspecialchars($v['placa']) ?>
            </td>

            <td>
                <?= htmlspecialchars($v['modelo']) ?>
            </td>

            <td>
                <?= htmlspecialchars($v['marca']) ?>
            </td>

            <td>
                <?= $v['ano'] ?>
            </td>

            <td>
                <?= (int) $v['ativo'] === 1 ? 'Ativo' : 'Inativo' ?>
            </td>

            <td>

                <details>
                    <summary>Editar</summary>

                    <form method="post">

                        <input
                            type="hidden"
                            name="acao"
                            value="atualizar_veiculo"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $v['id'] ?>"
                        >

                        <input
                            type="text"
                            name="placa"
                            value="<?= htmlspecialchars($v['placa']) ?>"
                            required
                        >

                        <input
                            type="text"
                            name="modelo"
                            value="<?= htmlspecialchars($v['modelo']) ?>"
                            required
                        >

                        <input
                            type="text"
                            name="marca"
                            value="<?= htmlspecialchars($v['marca']) ?>"
                            required
                        >

                        <input
                            type="number"
                            name="ano"
                            value="<?= $v['ano'] ?>"
                            required
                        >

                        <button type="submit">
                            Salvar alteracao
                        </button>

                    </form>
                </details>

                <?php if ((int) $v['ativo'] === 1): ?>

                    <form
                        method="post"
                        onsubmit="return confirm('Inativar este veiculo?');"
                        style="display:inline;"
                    >

                        <input
                            type="hidden"
                            name="acao"
                            value="inativar_veiculo"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $v['id'] ?>"
                        >

                        <button
                            type="submit"
                            class="btn-excluir"
                        >
                            Inativar
                        </button>

                    </form>

                <?php else: ?>

                    <form
                        method="post"
                        style="display:inline;"
                    >

                        <input
                            type="hidden"
                            name="acao"
                            value="ativar_veiculo"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $v['id'] ?>"
                        >

                        <button type="submit">
                            Ativar
                        </button>

                    </form>

                <?php endif; ?>

            </td>
        </tr>

        <?php endforeach; ?>

    </table>
</section>

    <section>
    <h2>Motoristas Cadastrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Status</th>
            <th>Acao</th>
        </tr>

        <?php foreach ($motoristas as $m): ?>

        <tr>
            <td><?= $m['id'] ?></td>

            <td>
                <?= htmlspecialchars($m['nome']) ?>
            </td>

            <td>
                <?= htmlspecialchars($m['cpf']) ?>
            </td>

            <td>
                <?= (int) $m['ativo'] === 1 ? 'Ativo' : 'Inativo' ?>
            </td>

            <td>

                <details>
                    <summary>Editar</summary>

                    <form method="post">

                        <input
                            type="hidden"
                            name="acao"
                            value="atualizar_motorista"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $m['id'] ?>"
                        >

                        <input
                            type="text"
                            name="nome"
                            value="<?= htmlspecialchars($m['nome']) ?>"
                            required
                        >

                        <input
                            type="text"
                            name="cpf"
                            value="<?= htmlspecialchars($m['cpf']) ?>"
                            required
                        >

                        <button type="submit">
                            Salvar alteracao
                        </button>

                    </form>
                </details>


                <?php if ((int) $m['ativo'] === 1): ?>

                    <form
                        method="post"
                        onsubmit="return confirm('Inativar este motorista?');"
                        style="display:inline;"
                    >

                        <input
                            type="hidden"
                            name="acao"
                            value="inativar_motorista"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $m['id'] ?>"
                        >

                        <button
                            type="submit"
                            class="btn-excluir"
                        >
                            Inativar
                        </button>

                    </form>

                <?php else: ?>

                    <form
                        method="post"
                        style="display:inline;"
                    >

                        <input
                            type="hidden"
                            name="acao"
                            value="ativar_motorista"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $m['id'] ?>"
                        >

                        <button type="submit">
                            Ativar
                        </button>

                    </form>

                <?php endif; ?>

            </td>
        </tr>

        <?php endforeach; ?>

    </table>
</section>

    <section>
        <h2>Vinculos Ativos</h2>
        <table>
            <tr><th>ID</th><th>Placa</th><th>Modelo</th><th>Motorista</th><th>Inicio</th><th>Acao</th></tr>
            <?php foreach ($vinculosAtivos as $vi): ?>
            <tr>
                <td><?= $vi['id'] ?></td>
                <td><?= htmlspecialchars($vi['placa']) ?></td>
                <td><?= htmlspecialchars($vi['modelo']) ?></td>
                <td><?= htmlspecialchars($vi['motorista']) ?></td>
                <td><?= htmlspecialchars($vi['data_inicio']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Encerrar este vinculo?');" style="display:inline;">
                        <input type="hidden" name="acao" value="encerrar_vinculo">
                        <input type="hidden" name="id" value="<?= $vi['id'] ?>">
                        <button type="submit" class="btn-excluir">Encerrar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section>
        <h2>Historico de Vinculos</h2>
        <table>
            <tr><th>ID</th><th>Placa</th><th>Modelo</th><th>Motorista</th><th>Inicio</th><th>Fim</th><th>Status</th></tr>
            <?php foreach ($historico as $h): ?>
            <tr>
                <td><?= $h['id'] ?></td>
                <td><?= htmlspecialchars($h['placa']) ?></td>
                <td><?= htmlspecialchars($h['modelo']) ?></td>
                <td><?= htmlspecialchars($h['motorista']) ?></td>
                <td><?= htmlspecialchars($h['data_inicio']) ?></td>
                <td><?= $h['data_fim'] ? htmlspecialchars($h['data_fim']) : '-' ?></td>
                <td><?= $h['data_fim'] ? 'Encerrado' : 'Ativo' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

</body>
</html>





