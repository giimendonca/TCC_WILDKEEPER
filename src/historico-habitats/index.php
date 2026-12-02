<?php
session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

// Verifica se o usuário possui permissão para consultar animais.
requireNivel(20);

// Filtros da consulta.
$animalFiltrado = trim($_GET['animal'] ?? "");
$dataInicial = trim($_GET['data_inicial'] ?? "");
$dataFinal = trim($_GET['data_final'] ?? "");

$sql = "SELECT
    historico_habitats.id,
    historico_habitats.data_mudanca,
    historico_habitats.motivo,
    animais.id AS animal_id,
    animais.nome AS animal_nome,
    habitat_anterior.nome AS habitat_anterior_nome,
    habitat_novo.nome AS habitat_novo_nome,
    users.nome AS funcionario_nome
FROM historico_habitats
INNER JOIN animais ON animais.id = historico_habitats.animal_id
INNER JOIN habitats AS habitat_anterior ON habitat_anterior.id = historico_habitats.habitat_anterior_id
INNER JOIN habitats AS habitat_novo ON habitat_novo.id = historico_habitats.habitat_novo_id
INNER JOIN users ON users.id = historico_habitats.funcionario_id
WHERE historico_habitats.instituicao_id = ?";

$params = [$_SESSION['instituicao_id']];
$types = "i";

if ($animalFiltrado !== "") {
    $sql .= " AND animais.nome LIKE ?";
    $params[] = "%{$animalFiltrado}%";
    $types .= "s";
}

if ($dataInicial !== "") {
    $sql .= " AND historico_habitats.data_mudanca >= ?";
    $params[] = $dataInicial;
    $types .= "s";
}

if ($dataFinal !== "") {
    $sql .= " AND historico_habitats.data_mudanca <= ?";
    $params[] = $dataFinal;
    $types .= "s";
}

$sql .= " ORDER BY historico_habitats.data_mudanca DESC, historico_habitats.id DESC";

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
    <title>Histórico de Habitats | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/tabela.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>
<body>
    <?php include "../includes/dashboard-header.php" ?>

    <main>
        <section>
            <h1>Histórico de Habitats</h1>
            <p>Consulte as movimentações dos animais entre os habitats da instituição.</p>

            <form action="index.php" method="get">
                <label for="animal">Animal</label>
                <input type="text" name="animal" id="animal" placeholder="Pesquisar pelo nome do animal" value="<?= htmlspecialchars($animalFiltrado, ENT_QUOTES, "UTF-8") ?>">

                <label for="data_inicial">Data inicial</label>
                <input type="date" name="data_inicial" id="data_inicial" value="<?= htmlspecialchars($dataInicial, ENT_QUOTES, "UTF-8") ?>">

                <label for="data_final">Data final</label>
                <input type="date" name="data_final" id="data_final" value="<?= htmlspecialchars($dataFinal, ENT_QUOTES, "UTF-8") ?>">

                <button type="submit">Pesquisar</button>
                <a href="index.php">Limpar filtros</a>
            </form>

            <table border="1" id="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Animal</th>
                        <th>Habitat anterior</th>
                        <th>Novo habitat</th>
                        <th>Motivo</th>
                        <th>Responsável</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($movimentacao = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= date("d/m/Y", strtotime($movimentacao['data_mudanca'])) ?></td>
                                <td><?= htmlspecialchars($movimentacao['animal_nome']) ?></td>
                                <td><?= htmlspecialchars($movimentacao['habitat_anterior_nome']) ?></td>
                                <td><?= htmlspecialchars($movimentacao['habitat_novo_nome']) ?></td>
                                <td><?= htmlspecialchars($movimentacao['motivo']) ?></td>
                                <td><?= htmlspecialchars($movimentacao['funcionario_nome']) ?></td>
                                <td><a href="../animais/mostrar_animal.php?id=<?= (int) $movimentacao['animal_id'] ?>">Ver animal</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">Nenhuma movimentação encontrada.</td>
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
