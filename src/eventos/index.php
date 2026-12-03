<?php

session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

// ====================================
// Verificações de sessão
// ====================================

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(20);

// ====================================
// Filtros
// ====================================

$tituloFiltrado = trim($_GET['titulo'] ?? "");
$tipoFiltrado = trim($_GET['tipo'] ?? "");
$statusFiltrado = trim($_GET['status'] ?? "");

// ====================================
// SELECT dos eventos
// ====================================

$sql = "SELECT
    eventos.id,
    eventos.titulo,
    eventos.descricao,
    eventos.tipo,
    eventos.data_inicio,
    eventos.data_fim,
    eventos.status,
    eventos.animal_id,
    eventos.habitat_id,
    animais.nome AS animal_nome,
    habitats.nome AS habitat_nome,
    eventos.funcionario_id,
    users.nome AS funcionario_nome
FROM eventos
LEFT JOIN animais ON animais.id = eventos.animal_id
LEFT JOIN habitats ON habitats.id = eventos.habitat_id
INNER JOIN users ON users.id = eventos.funcionario_id
WHERE eventos.instituicao_id = ?";

$params = [
    $_SESSION['instituicao_id']
];

$types = "i";

$sql .= " ORDER BY eventos.data_inicio DESC";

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
    <title>Eventos | WildKeeper</title>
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

            <h1>Gerenciamento de Eventos</h1>

            <p>Consulte, pesquise e acompanhe os eventos cadastrados na instituição.</p>

            <?php if (nivelMinimo(40)): ?>
                <a class="botao-cadastro" href="cadastrar_evento.php">Cadastrar Evento</a>
            <?php endif; ?>

            <form action="index.php" method="get" data-filtros-tabela>

                <label for="titulo">Título</label>
                <input type="text" data-pesquisa="titulo" data-campos="titulo" name="titulo" id="titulo" placeholder="Encontrar pelo título" value="<?= htmlspecialchars($tituloFiltrado) ?>">

                <label for="tipo">Tipo</label>
                <select name="tipo" id="tipo">
                    <option value="">Todos</option>
                    <option value="Consulta" <?= $tipoFiltrado == "Consulta" ? "selected" : "" ?>>Consulta</option>
                    <option value="Vacinação" <?= $tipoFiltrado == "Vacinação" ? "selected" : "" ?>>Vacinação</option>
                    <option value="Manutenção" <?= $tipoFiltrado == "Manutenção" ? "selected" : "" ?>>Manutenção</option>
                    <option value="Transferência" <?= $tipoFiltrado == "Transferência" ? "selected" : "" ?>>Transferência</option>
                    <option value="Outro" <?= $tipoFiltrado == "Outro" ? "selected" : "" ?>>Outro</option>
                </select>

                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Todos</option>
                    <option value="Agendado" <?= $statusFiltrado == "Agendado" ? "selected" : "" ?>>Agendado</option>
                    <option value="Em andamento" <?= $statusFiltrado == "Em andamento" ? "selected" : "" ?>>Em andamento</option>
                    <option value="Concluído" <?= $statusFiltrado == "Concluído" ? "selected" : "" ?>>Concluído</option>
                    <option value="Cancelado" <?= $statusFiltrado == "Cancelado" ? "selected" : "" ?>>Cancelado</option>
                </select>

                <button type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Pesquisar</button>
                <button type="button" data-limpar-filtros><i class="fa-solid fa-eraser" aria-hidden="true"></i> Limpar filtros</button>

            </form>

            <table border="1" id="tabela">

                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Animal</th>
                        <th>Habitat</th>
                        <th>Funcionário</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($evento = $result->fetch_assoc()): ?>

                            <tr>

                                <td data-campo="titulo"><?= htmlspecialchars($evento['titulo']) ?></td>

                                <td data-campo="tipo"><?= htmlspecialchars($evento['tipo']) ?></td>

                                <td><?= date("d/m/Y H:i", strtotime($evento['data_inicio'])) ?></td>

                                <td><?= date("d/m/Y H:i", strtotime($evento['data_fim'])) ?></td>

                                <td>
                                    <?= $evento['animal_nome'] ? htmlspecialchars($evento['animal_nome']) : "—" ?>
                                </td>

                                <td>
                                    <?= $evento['habitat_nome'] ? htmlspecialchars($evento['habitat_nome']) : "—" ?>
                                </td>

                                <td><?= htmlspecialchars($evento['funcionario_nome']) ?></td>

                                <td data-campo="status"><?= htmlspecialchars($evento['status']) ?></td>

                                <td>
                                    <a href="mostrar_evento.php?id=<?= $evento['id'] ?>" class="acao-visualizar"><i class="fa-solid fa-eye" aria-hidden="true"></i> <i class="fa-regular fa-calendar" aria-hidden="true"></i> Ver informações</a>
                                    <a href="editar_evento.php?id=<?= $evento['id'] ?>" class="acao-editar"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar</a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9">Nenhum evento encontrado.</td>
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