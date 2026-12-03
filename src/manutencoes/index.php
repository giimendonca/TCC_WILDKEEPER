<?php

session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

requireNivel(40);

// ====================================
// Filtros
// ====================================

$titulo = trim($_GET['titulo'] ?? "");
$nomeHabitat = trim($_GET['nome_habitat'] ?? "");
$nomeFuncionario = trim($_GET['nome_funcionario'] ?? "");
$dataManutencao = trim($_GET['data_manutencao'] ?? "");
$status = trim($_GET['status'] ?? "");

// ====================================
// SELECT
// ====================================

$sql = "SELECT
    eventos.id AS evento_id,
    eventos.titulo,
    eventos.descricao AS evento_descricao,
    eventos.data_inicio,
    eventos.data_fim,
    eventos.status AS evento_status,

    habitats.id AS habitat_id,
    habitats.nome AS habitat_nome,

    users.id AS funcionario_id,
    users.nome AS funcionario_nome,

    manutencao_habitats.id AS manutencao_id,
    manutencao_habitats.descricao AS manutencao_descricao

FROM eventos

INNER JOIN habitats ON eventos.habitat_id = habitats.id
INNER JOIN users ON eventos.funcionario_id = users.id

LEFT JOIN manutencao_habitats
    ON manutencao_habitats.evento_id = eventos.id

WHERE eventos.tipo = 'Manutenção'
AND eventos.instituicao_id = ?";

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
    <title>Manutenções | WildKeeper</title>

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

            <h1>Gerenciamento de Manutenções</h1>

            <form action="index.php" method="get" data-filtros-tabela>

                <label for="titulo">Título</label>
                <input type="text" data-pesquisa="titulo" data-campos="titulo" name="titulo" id="titulo" placeholder="Encontrar pelo título do evento" value="<?= htmlspecialchars($titulo) ?>">

                <label for="nome_habitat">Habitat</label>
                <input type="text" data-pesquisa="nome_habitat" data-campos="nome_habitat" name="nome_habitat" id="nome_habitat" placeholder="Encontrar pelo nome do habitat" value="<?= htmlspecialchars($nomeHabitat) ?>">

                <label for="nome_funcionario">Funcionário</label>
                <input type="text" data-pesquisa="nome_funcionario" data-campos="nome_funcionario" name="nome_funcionario" id="nome_funcionario" placeholder="Encontrar pelo funcionário responsável" value="<?= htmlspecialchars($nomeFuncionario) ?>">

                <label for="data_manutencao">Data da Manutenção</label>
                <input type="date" name="data_manutencao" id="data_manutencao" value="<?= htmlspecialchars($dataManutencao) ?>">

                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Todos</option>
                    <option value="Agendado" <?= $status == 'Agendado' ? 'selected' : '' ?>>Agendado</option>
                    <option value="Em andamento" <?= $status == 'Em andamento' ? 'selected' : '' ?>>Em andamento</option>
                    <option value="Concluído" <?= $status == 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                    <option value="Cancelado" <?= $status == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                </select>

                <button type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Pesquisar</button>
                <button type="button" data-limpar-filtros><i class="fa-solid fa-eraser" aria-hidden="true"></i> Limpar filtros</button>

            </form>

            <table border="1" id="tabela">

                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Habitat</th>
                        <th>Funcionário Responsável</th>
                        <th>Data da Manutenção</th>
                        <th>Status</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($manutencao = $result->fetch_assoc()): ?>

                            <tr>

                                <td data-campo="titulo">
                                    <?= htmlspecialchars($manutencao['titulo']) ?>
                                </td>

                                <td data-campo="nome_habitat">
                                    <?= htmlspecialchars($manutencao['habitat_nome']) ?>
                                </td>

                                <td data-campo="nome_funcionario">
                                    <?= htmlspecialchars($manutencao['funcionario_nome']) ?>
                                </td>

                                <td data-campo="data_manutencao" data-valor="<?= htmlspecialchars(substr($manutencao['data_inicio'], 0, 10)) ?>">
                                    <?= htmlspecialchars($manutencao['data_inicio']) ?>
                                </td>

                                <td data-campo="status">
                                    <?= htmlspecialchars($manutencao['evento_status']) ?>
                                </td>

                                <td>
                                    <?php if ($manutencao['manutencao_id']): ?>
                                        <?= htmlspecialchars($manutencao['manutencao_descricao']) ?>
                                    <?php else: ?>
                                        Não realizada.
                                    <?php endif; ?>
                                </td>

                                <td>

                                    <?php if (($manutencao['evento_status'] == 'Agendado' || $manutencao['evento_status'] == 'Em andamento') && !$manutencao['manutencao_id']): ?>

                                        <a href="realizar_manutencao.php?evento_id=<?= $manutencao['evento_id'] ?>" class="acao-realizar"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> 
                                            Realizar manutenção
                                        </a>

                                    <?php elseif ($manutencao['manutencao_id']): ?>

                                        <a href="mostrar_manutencao.php?id=<?= $manutencao['manutencao_id'] ?>" class="acao-visualizar"><i class="fa-solid fa-eye" aria-hidden="true"></i> 
                                            Ver informações
                                        </a>

                                        <a href="editar_manutencao.php?id=<?= $manutencao['manutencao_id'] ?>" class="acao-editar"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> 
                                            Editar
                                        </a>

                                    <?php else: ?>

                                        <a href="../eventos/mostrar_evento.php?id=<?= $manutencao['evento_id'] ?>" class="acao-evento"><i class="fa-regular fa-calendar" aria-hidden="true"></i> 
                                            Ver evento
                                        </a>

                                        <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">Nenhuma manutenção encontrada.</td>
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