<?php
include "../includes/funcoes.php";
include "../includes/conexao.php";
session_start();

include "../includes/autenticacao.php";

// Verifica se já existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Busca os dados do usuário logado
$sql = "SELECT
    users.id,
    users.nome,
    users.cpf,
    users.data_nascimento,
    users.genero,
    users.telefone,
    users.email,
    users.status,
    cargos.nome AS cargo_nome
FROM users
INNER JOIN cargos ON cargos.id = users.cargo_id
WHERE users.id = ? AND users.instituicao_id = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $_SESSION['id'], $_SESSION['instituicao_id']);
$stmt->execute();

$result = $stmt->get_result();

$usuario = $result->fetch_assoc();

if (!$usuario) {
    die("Usuário não encontrado.");
}

// Busca os próximos eventos do usuário
$sql = "SELECT
    eventos.id,
    eventos.titulo,
    eventos.data_inicio,
    eventos.status
FROM eventos
WHERE eventos.instituicao_id = ?
AND eventos.funcionario_id = ?
AND eventos.data_inicio >= NOW()
AND eventos.status IN ('Agendado', 'Em andamento')
ORDER BY eventos.data_inicio ASC
LIMIT 5";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $_SESSION['instituicao_id'], $_SESSION['id']);
$stmt->execute();

$proximosEventos = $stmt->get_result();

// Busca os últimos eventos registrados
$sql = "SELECT
    eventos.id,
    eventos.titulo,
    eventos.data_inicio,
    eventos.status
FROM eventos
WHERE eventos.instituicao_id = ?
AND eventos.funcionario_id = ?
ORDER BY eventos.data_inicio DESC
LIMIT 5";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $_SESSION['instituicao_id'], $_SESSION['id']);
$stmt->execute();

$ultimosEventos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/perfil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>

    <main class="pagina-perfil">
        <section class="perfil-boas-vindas">
            <h1>Olá, <?= htmlspecialchars($usuario['nome']) ?>!</h1>
            <p>Seja bem-vinda(o) ao seu perfil.</p>
        </section>

        <section class="perfil-secao perfil-eventos">
            <div class="perfil-secao-cabecalho"><h2>Seus próximos eventos</h2><span class="perfil-etiqueta"><i class="fa-regular fa-calendar"></i> Agenda</span></div>

            <?php if ($proximosEventos->num_rows > 0): ?>

                <?php while ($evento = $proximosEventos->fetch_assoc()): ?>

                    <article class="perfil-evento-card">
                        <h3><?= htmlspecialchars($evento['titulo']) ?></h3>

                        <p><?= date('d/m/Y H:i', strtotime($evento['data_inicio'])) ?></p>

                        <p><?= htmlspecialchars($evento['status']) ?></p>
                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Você não possui próximos eventos.</p>

            <?php endif; ?>
        </section>

        <section class="perfil-secao perfil-eventos">
            <div class="perfil-secao-cabecalho"><h2>Últimos eventos registrados</h2><span class="perfil-etiqueta"><i class="fa-solid fa-clock-rotate-left"></i> Histórico</span></div>

            <?php if ($ultimosEventos->num_rows > 0): ?>

                <?php while ($evento = $ultimosEventos->fetch_assoc()): ?>

                    <article>
                        <h3><?= htmlspecialchars($evento['titulo']) ?></h3>

                        <p><?= date('d/m/Y H:i', strtotime($evento['data_inicio'])) ?></p>

                        <p><?= htmlspecialchars($evento['status']) ?></p>
                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Nenhum evento registrado.</p>

            <?php endif; ?>
        </section>

        <section class="perfil-secao perfil-informacoes">
            <div class="perfil-secao-cabecalho"><h2>Suas informações</h2><span class="perfil-etiqueta"><i class="fa-regular fa-user"></i> Dados pessoais</span></div>

            <article class="perfil-dado-card">
                <h3><i class="fa-regular fa-user"></i> Nome</h3>
                <p><?= htmlspecialchars($usuario['nome']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-regular fa-id-card"></i> CPF</h3>
                <p><?= htmlspecialchars($usuario['cpf']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-regular fa-calendar"></i> Data de nascimento</h3>
                <p><?= htmlspecialchars($usuario['data_nascimento']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-solid fa-venus-mars"></i> Gênero</h3>
                <p><?= htmlspecialchars($usuario['genero']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-solid fa-phone"></i> Telefone</h3>
                <p><?= htmlspecialchars($usuario['telefone']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-regular fa-envelope"></i> Email</h3>
                <p><?= htmlspecialchars($usuario['email']) ?></p>
            </article>

            <a class="perfil-botao-editar" href="editar_usuario.php"><i class="fa-solid fa-pen-to-square"></i> Editar informações</a>
        </section>

        <section class="perfil-secao perfil-profissional">
            <div class="perfil-secao-cabecalho"><h2>Informações profissionais</h2><span class="perfil-etiqueta"><i class="fa-solid fa-briefcase"></i> Vínculo</span></div>

            <article class="perfil-dado-card">
                <h3><i class="fa-solid fa-briefcase"></i> Cargo</h3>
                <p><?= htmlspecialchars($usuario['cargo_nome']) ?></p>
            </article>

            <article class="perfil-dado-card">
                <h3><i class="fa-solid fa-circle-check"></i> Status</h3>
                <p><?= htmlspecialchars($usuario['status']) ?></p>
            </article>
        </section>
    </main>

    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>