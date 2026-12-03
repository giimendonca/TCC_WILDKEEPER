<?php

session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

// Verifica se já existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(60);

// Pega o id da consulta
$consultaId = trim($_GET['id'] ?? '');

// Verifica se o id veio vazio
if (empty($consultaId)) {
    die("ID inválido.");
}

// Faz o SELECT da consulta junto com o evento
$sql = "SELECT
    consultas.id,
    consultas.evento_id,
    consultas.diagnostico,
    consultas.tratamento,
    consultas.observacoes,
    consultas.data_retorno,

    eventos.titulo,
    eventos.data_inicio,
    eventos.data_fim,
    eventos.status AS evento_status,

    animais.id AS animal_id,
    animais.nome AS animal_nome,

    users.id AS funcionario_id,
    users.nome AS funcionario_nome

FROM consultas

INNER JOIN eventos ON consultas.evento_id = eventos.id
INNER JOIN animais ON eventos.animal_id = animais.id
INNER JOIN users ON eventos.funcionario_id = users.id

WHERE consultas.id = ?
AND eventos.instituicao_id = ?
AND eventos.tipo = 'Consulta'";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $consultaId, $_SESSION['instituicao_id']);
$stmt->execute();

$result = $stmt->get_result();

$consulta = $result->fetch_assoc();

// Verifica se a consulta foi encontrada
if (!$consulta) {
    die("Consulta não encontrada.");
}

// Busca os medicamentos associados à consulta
$sqlMedicamentos = "SELECT
    medicamentos.nome,
    medicamentos_consulta.dosagem,
    medicamentos_consulta.observacoes
FROM medicamentos_consulta
INNER JOIN medicamentos ON medicamentos_consulta.medicamento_id = medicamentos.id
WHERE medicamentos_consulta.consulta_id = ?
AND medicamentos.instituicao_id = ?";

$stmtMedicamentos = $conexao->prepare($sqlMedicamentos);
$stmtMedicamentos->bind_param("ii", $consultaId, $_SESSION['instituicao_id']);
$stmtMedicamentos->execute();

$resultMedicamentos = $stmtMedicamentos->get_result();

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>

    <main>
        <section class="pagina-detalhe">
            <a href="index.php" class="botao-voltar" onclick="if (history.length > 1) { history.back(); return false; }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar</a>

            <article>
                <div>
                    <h1>Consulta #<?= htmlspecialchars($consulta['id']) ?></h1>

                    <p>
                        Animal:
                        <?= htmlspecialchars($consulta['animal_nome']) ?>
                    </p>

                    <p>
                        Veterinário Responsável:
                        <?= htmlspecialchars($consulta['funcionario_nome']) ?>
                    </p>
                </div>
            </article>

            <article>
                <h2>Informações da Consulta</h2>

                <p>
                    <strong>Data da consulta:</strong>
                    <?= htmlspecialchars($consulta['data_inicio']) ?>
                </p>

                <p>
                    <strong>Data de término:</strong>
                    <?= htmlspecialchars($consulta['data_fim'] ?? '') ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?= htmlspecialchars($consulta['evento_status']) ?>
                </p>

                <p>
                    <strong>Data de retorno:</strong>
                    <?= htmlspecialchars($consulta['data_retorno'] ?? '') ?>
                </p>
            </article>

            <article>
                <h2>Diagnóstico</h2>

                <p>
                    <?= nl2br(htmlspecialchars($consulta['diagnostico'] ?? '')) ?>
                </p>
            </article>

            <article>
                <h2>Tratamento</h2>

                <p>
                    <?= nl2br(htmlspecialchars($consulta['tratamento'] ?? '')) ?>
                </p>
            </article>

            <article>
                <h2>Observações</h2>

                <?php if (!empty($consulta['observacoes'])): ?>
                    <p>
                        <?= nl2br(htmlspecialchars($consulta['observacoes'])) ?>
                    </p>
                <?php else: ?>
                    <p>Nenhuma observação registrada.</p>
                <?php endif; ?>

            </article>

            <article>
                <h2>Medicamentos</h2>

                <?php if ($resultMedicamentos->num_rows > 0): ?>

                    <table border="1">
                        <thead>
                            <tr>
                                <th>Medicamento</th>
                                <th>Dosagem</th>
                                <th>Observações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($medicamento = $resultMedicamentos->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($medicamento['nome']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($medicamento['dosagem']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($medicamento['observacoes'] ?? '') ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                <?php else: ?>

                    <p>Nenhum medicamento associado a esta consulta.</p>

                <?php endif; ?>

            </article>

            <div>
                
            </div>

        </section>
    </main>

    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>
