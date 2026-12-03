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
requireNivel(100);

// Pega o id do funcionário
$funcionarioId = trim($_GET['id'] ?? '');

// Verifica se o id veio vazio
if (empty($funcionarioId)) {
    die("ID inválido.");
}

// Faz o SELECT dos funcionários
$sql = "SELECT 
    users.id,
    users.nome, 
    users.cpf, 
    users.data_nascimento, 
    users.genero, 
    users.telefone, 
    users.email, 
    users.status,
    cargos.id AS cargo_id,
    cargos.nome AS cargo_nome
FROM users
INNER JOIN cargos ON cargos.id = users.cargo_id
WHERE users.instituicao_id = ? AND users.id = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $_SESSION['instituicao_id'], $funcionarioId);
$stmt->execute();

$result = $stmt->get_result();

$funcionario = $result->fetch_assoc();

// Verifica se o funcionário foi encontrado
if(!$funcionario){
    die("Funcionário não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionário | WildKeeper</title>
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
            <h1>Funcionário: <?= htmlspecialchars($funcionario['nome']) ?></h1>

            <article>
                <h2>Informações Pessoais</h2>

                <p>CPF: <?= htmlspecialchars($funcionario['cpf']) ?></p>
                <p>Data de nascimento: <?= htmlspecialchars($funcionario['data_nascimento']) ?></p>
                <p>Gênero: <?= htmlspecialchars($funcionario['genero']) ?></p>
            </article>

            <article>
                <h2>Contato</h2>

                <p>Telefone: <?= htmlspecialchars($funcionario['telefone']) ?></p>
                <p>Email: <?= htmlspecialchars($funcionario['email']) ?></p>
            </article>

            <article>
                <h2>Informações Profissionais</h2>

                <p>Cargo: <?= htmlspecialchars($funcionario['cargo_nome']) ?></p>
                <p>Status: <?= htmlspecialchars($funcionario['status']) ?></p>
            </article>

            <a class="acao-editar" href="editar_funcionario.php?id=<?= $funcionarioId ?>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar</a>
            
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>