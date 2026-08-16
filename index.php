<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Database\Connection;
use App\Entity\Veiculo;
use App\Entity\Motorista;
use App\Entity\VeiculoMotorista;
use App\Repository\VeiculoRepository;
use App\Repository\MotoristaRepository;
use App\Repository\VeiculoMotoristaRepository;

$pdo = Connection::connect();
$veiculoRepo = new VeiculoRepository($pdo);
$motoristaRepo = new MotoristaRepository($pdo);
$vinculoRepo = new VeiculoMotoristaRepository($pdo);

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_veiculo') {
            $veiculo = new Veiculo($_POST['placa'], $_POST['modelo'], $_POST['marca'], (int) $_POST['ano']);
            $veiculoRepo->salvar($veiculo);
            $mensagem = 'Veiculo cadastrado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_motorista') {
            $motorista = new Motorista($_POST['nome'], $_POST['cpf']);
            $motoristaRepo->salvar($motorista);
            $mensagem = 'Motorista cadastrado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'vincular') {
            $vinculo = new VeiculoMotorista((int) $_POST['id_veiculo'], (int) $_POST['id_motorista']);
            $vinculoRepo->vincular($vinculo);
            $mensagem = 'Vinculo criado com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'excluir_veiculo') {
            $veiculoRepo->excluir((int) $_POST['id']);
            $mensagem = 'Veiculo excluido com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'excluir_motorista') {
            $motoristaRepo->excluir((int) $_POST['id']);
            $mensagem = 'Motorista excluido com sucesso!';
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'excluir_vinculo') {
            $vinculoRepo->excluir((int) $_POST['id']);
            $mensagem = 'Vinculo excluido com sucesso!';
        }
    } catch (\InvalidArgumentException $e) {
        $mensagem = 'Erro de validacao: ' . $e->getMessage();
    } catch (\PDOException $e) {
        $mensagem = 'Erro no banco de dados: ' . $e->getMessage();
    }
}

$veiculos = $veiculoRepo->listarTodos();
$motoristas = $motoristaRepo->listarTodos();
$vinculos = $vinculoRepo->listarAtivos();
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
                    <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['placa']) ?> - <?= htmlspecialchars($v['modelo']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="id_motorista" required>
                <option value="">Selecione o motorista</option>
                <?php foreach ($motoristas as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nome']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Vincular</button>
        </form>
    </section>

    <section>
        <h2>Veiculos Cadastrados</h2>
        <table>
            <tr><th>ID</th><th>Placa</th><th>Modelo</th><th>Marca</th><th>Ano</th><th>Acao</th></tr>
            <?php foreach ($veiculos as $v): ?>
            <tr>
                <td><?= $v['id'] ?></td>
                <td><?= htmlspecialchars($v['placa']) ?></td>
                <td><?= htmlspecialchars($v['modelo']) ?></td>
                <td><?= htmlspecialchars($v['marca']) ?></td>
                <td><?= $v['ano'] ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Excluir este veiculo?');" style="display:inline;">
                        <input type="hidden" name="acao" value="excluir_veiculo">
                        <input type="hidden" name="id" value="<?= $v['id'] ?>">
                        <button type="submit" class="btn-excluir">Excluir</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section>
        <h2>Motoristas Cadastrados</h2>
        <table>
            <tr><th>ID</th><th>Nome</th><th>CPF</th><th>Acao</th></tr>
            <?php foreach ($motoristas as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= htmlspecialchars($m['nome']) ?></td>
                <td><?= htmlspecialchars($m['cpf']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Excluir este motorista?');" style="display:inline;">
                        <input type="hidden" name="acao" value="excluir_motorista">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="btn-excluir">Excluir</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section>
        <h2>Vinculos Ativos</h2>
        <table>
            <tr><th>ID</th><th>Placa</th><th>Modelo</th><th>Motorista</th><th>Acao</th></tr>
            <?php foreach ($vinculos as $vi): ?>
            <tr>
                <td><?= $vi['id'] ?></td>
                <td><?= htmlspecialchars($vi['placa']) ?></td>
                <td><?= htmlspecialchars($vi['modelo']) ?></td>
                <td><?= htmlspecialchars($vi['motorista']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Excluir este vinculo?');" style="display:inline;">
                        <input type="hidden" name="acao" value="excluir_vinculo">
                        <input type="hidden" name="id" value="<?= $vi['id'] ?>">
                        <button type="submit" class="btn-excluir">Excluir</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

</body>
</html>
