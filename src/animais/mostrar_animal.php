<?php
session_start();

include "../includes/conexao.php";
include "../includes/autenticacao.php";

// Verifica se ja existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(20);

// Pega o id da Animal
$animalId = trim($_GET['id'] ?? '');

// Verifica se o id veio vazio
if (empty($animalId)) {
    die("ID inválido.");
}

// Faz o SELECT dos Animais
$sql = "SELECT 
    animais.id,
    animais.nome,

    especies.id AS especie_id,
    especies.nome_popular AS especie_nome,
    especies.nome_cientifico AS especie_nome_cientifico,

    animais.sexo,
    animais.data_nascimento,
    animais.data_chegada,
    animais.peso,
    animais.altura,
    animais.microchip,
    animais.observacoes,

    habitats.id AS habitat_id,
    habitats.nome AS habitat_nome,

    status_animais.id AS status_animal_id,
    status_animais.nome AS status_animal_nome,

    saude_status.id AS saude_status_id,
    saude_status.nome AS saude_status_nome

FROM animais
INNER JOIN especies ON especies.id = animais.especie_id
INNER JOIN habitats ON habitats.id = animais.habitat_id
INNER JOIN status_animais ON status_animais.id = animais.status_id
INNER JOIN saude_status ON saude_status.id = animais.saude_status_id
WHERE animais.instituicao_id = ? AND animais.id = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $_SESSION['instituicao_id'], $animalId);
$stmt->execute();

$result = $stmt->get_result();

$animal = $result->fetch_assoc();

// Verifica se a Animal foi encontrada
if (!$animal) {
    die("Animal não encontrado.");
}

// Faz o SELECT das fotos do animal
$sqlFotos = "SELECT 
    id,
    caminho_arquivo,
    descricao
FROM animais_fotos
WHERE animal_id = ? AND instituicao_id = ?
ORDER BY id ASC";

$stmtFotos = $conexao->prepare($sqlFotos);
$stmtFotos->bind_param("ii", $animalId, $_SESSION['instituicao_id']);
$stmtFotos->execute();

$resultFotos = $stmtFotos->get_result();

// Busca o histórico de mudanças de habitat do animal
$sqlHistorico = "SELECT
    historico_habitats.data_mudanca,
    historico_habitats.motivo,
    habitat_anterior.nome AS habitat_anterior_nome,
    habitat_novo.nome AS habitat_novo_nome,
    users.nome AS funcionario_nome
FROM historico_habitats
INNER JOIN habitats AS habitat_anterior ON habitat_anterior.id = historico_habitats.habitat_anterior_id
INNER JOIN habitats AS habitat_novo ON habitat_novo.id = historico_habitats.habitat_novo_id
INNER JOIN users ON users.id = historico_habitats.funcionario_id
WHERE historico_habitats.animal_id = ?
AND historico_habitats.instituicao_id = ?
ORDER BY historico_habitats.data_mudanca DESC, historico_habitats.id DESC";

$stmtHistorico = $conexao->prepare($sqlHistorico);
$stmtHistorico->bind_param("ii", $animalId, $_SESSION['instituicao_id']);
$stmtHistorico->execute();
$resultHistorico = $stmtHistorico->get_result();


?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>
    <main>
        <section class="pagina-detalhe pagina-animal">
            <a href="index.php" class="botao-voltar" onclick="if (history.length > 1) { history.back(); return false; }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar</a>
            <div>
                <h1><?= htmlspecialchars($animal['nome']) ?></h1>
                <h2><?= htmlspecialchars($animal['especie_nome']) ?> / <?= htmlspecialchars($animal['especie_nome_cientifico']) ?></h2>
                    <div class="animal-indicadores">
                        <span class="animal-badge animal-badge-status"><strong>Status:</strong> <?= htmlspecialchars($animal['status_animal_nome']) ?></span>
                        <span class="animal-badge animal-badge-saude"><strong>Saúde:</strong> <?= htmlspecialchars($animal['saude_status_nome']) ?></span>
                    </div>
                    <div class="animal-galeria">
                        <?php if ($resultFotos->num_rows > 0): ?>

                            <?php while ($foto = $resultFotos->fetch_assoc()): ?>

                                <img
                                    src="../../<?= htmlspecialchars($foto['caminho_arquivo']) ?>"
                                    alt="<?= htmlspecialchars($foto['descricao']) ?>">

                            <?php endwhile; ?>

                        <?php else: ?>

                            <span>Nenhuma foto cadastrada.</span>

                        <?php endif; ?>
                    </div>
                    <a class="acao-editar" href="editar_fotos.php?id=<?= htmlspecialchars($animalId) ?>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar Fotos</a>
            </div>


            <?php if (nivelMinimo(40)): ?>
                <a class="acao-editar" href="editar_animal.php?id=<?= $animalId ?>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar</a>
            <?php endif; ?>

            <article>
                <h3>Informações Gerais</h3>

                <p>Sexo: <?= htmlspecialchars($animal['sexo']) ?></p>
                <p>Nascimento: <?= htmlspecialchars($animal['data_nascimento']) ?></p>
                <p>Data de chegada: <?= htmlspecialchars($animal['data_chegada']) ?></p>
                <p>Altura: <?= htmlspecialchars($animal['altura']) ?> cm</p>
                <p>Peso: <?= htmlspecialchars($animal['peso']) ?> kg</p>
                <p>Microchip: <?= htmlspecialchars($animal['microchip']) ?></p>
            </article>

            <article>
                <h3>Observações</h3>
                <p><?= htmlspecialchars($animal['observacoes']) ?></p>
            </article>

            <article>
                <h3>Localização</h3>
                <p>Habitat Atual: <?= htmlspecialchars($animal['habitat_nome']) ?></p>
                <h4>Histórico de mudanças</h4>
                <?php if ($resultHistorico->num_rows > 0): ?>
                    <div class="historico-habitats">
                        <?php while ($mudanca = $resultHistorico->fetch_assoc()): ?>
                            <div class="historico-habitat-item">
                                <div class="historico-habitat-caminho">
                                    <span><?= htmlspecialchars($mudanca['habitat_anterior_nome']) ?></span>
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    <strong><?= htmlspecialchars($mudanca['habitat_novo_nome']) ?></strong>
                                </div>
                                <p><strong>Data:</strong> <?= date("d/m/Y", strtotime($mudanca['data_mudanca'])) ?></p>
                                <p><strong>Motivo:</strong> <?= nl2br(htmlspecialchars($mudanca['motivo'])) ?></p>
                                <p><strong>Responsável:</strong> <?= htmlspecialchars($mudanca['funcionario_nome']) ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="historico-sem-registros">Nenhuma mudança de habitat registrada para este animal.</p>
                <?php endif; ?>
            </article>

            <article>
                <h3>Vacinas</h3>
                <span>Histórico de Vacinas</span>
            </article>

            
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>