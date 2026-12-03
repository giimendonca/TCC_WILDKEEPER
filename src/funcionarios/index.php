<?php
session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

// ====================================
// Verificações de sessão
// ====================================

// Verifica se ja existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(100);

// ====================================
// Filtros
// ====================================

// Pega os filtros enviados pelo metódo GET
$nomeFiltrado = trim($_GET['nome'] ?? "");
$cargoFiltrado = trim($_GET['cargo'] ?? "");
$statusFiltrado = trim($_GET['status'] ?? "Ativo");

// Pega os cargos existentes
$cargos = selectTabela($conexao, "cargos");

// Faz o SELECT dos funcionários
$sql = "SELECT 
    users.id,
    users.nome, 
    users.status,
    cargos.id AS cargo_id,
    cargos.nome AS cargo_nome
FROM users
INNER JOIN cargos ON cargos.id = users.cargo_id
WHERE users.instituicao_id = ?";

// Declara os parâmetros e tipos iniciais da pesquisa
$params = [
    $_SESSION['instituicao_id']
];
$types = "i";

$stmt = $conexao->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/tabelas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>
    <main>
        <section>
            <h1>Funcionários <?= htmlspecialchars($_SESSION['instituicao_nome']) ?></h1>
            <a class="botao-cadastro" href="../funcionarios/cadastro_funcionario.php">Cadastrar Funcionário</a>

            <form action="index.php" method="get" data-filtros-tabela>
                <label for="nome">Nome</label>
                <input type="text" data-pesquisa="nome" data-campos="nome" name="nome" id="nome" placeholder="Pesquisar por nome" value="<?= htmlspecialchars($nomeFiltrado) ?>">

                <label for="cargo">Cargo</label>
                <select name="cargo" id="cargo">
                    <option value="">Todos</option>
                    <?php while ($cargo = $cargos->fetch_assoc()): ?>
                        <option value="<?= $cargo['id'] ?>" <?= ($cargoFiltrado == $cargo['id']) ? "selected" : "" ?>><?= htmlspecialchars($cargo['nome']) ?></option>
                    <?php endwhile; ?>
                </select>

                <label for="status">Status</label>
                <select name="status" id="status" data-valor-inicial="Ativo">
                    <option value="Ativo" <?= $statusFiltrado === 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                    <option value="Férias" <?= $statusFiltrado === 'Férias' ? 'selected' : '' ?>>Férias</option>
                    <option value="Afastado" <?= $statusFiltrado === 'Afastado' ? 'selected' : '' ?>>Afastado</option>
                    <option value="Desligado" <?= $statusFiltrado === 'Desligado' ? 'selected' : '' ?>>Desligado</option>
                </select>

                <button type="submit">Pesquisar</button>
                <button type="button" data-limpar-filtros>Limpar filtros</button>
            </form>

            <table border="1" id="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($funcionario = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-campo="nome"><?= htmlspecialchars($funcionario['nome']) ?></td>
                                <td data-campo="cargo" data-valor="<?= htmlspecialchars($funcionario['cargo_id']) ?>"><?= htmlspecialchars($funcionario['cargo_nome']) ?></td>
                                <td data-campo="status"><?= htmlspecialchars($funcionario['status']) ?></td>
                                <td><a href="mostrar_funcionario.php?id=<?= htmlspecialchars($funcionario['id']) ?>" class="acao-visualizar acao-visualizar"><i class="fa-solid fa-eye" aria-hidden="true"></i> <i class="fa-solid fa-eye" aria-hidden="true"></i> Ver informações</a> <a href="editar_funcionario.php?id=<?= htmlspecialchars($funcionario['id']) ?>" class="acao-editar acao-editar"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar</a></td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum funcionário encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>

    <script src="../../assets/js/tabela.js"></script>
</body>

</html>