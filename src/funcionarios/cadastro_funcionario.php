<?php
include "../includes/conexao.php";
include "../includes/funcoes.php";
session_start();
require_once __DIR__ . '/../includes/csrf.php';

include "../includes/autenticacao.php";

// Verifica se ja existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(100);

// Faz o select dos cargos existentes
$result = selectTabela($conexao, "cargos");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Funcionário | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>
    <main>
        <section>
            <a href="index.php" class="botao-voltar" onclick="if (history.length > 1) { history.back(); return false; }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar</a>
            <h1>Novo Funcionário</h1>

            <form action="salvar_funcionario.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
                <label for="nome">Nome do Funcionário</label>
                <input type="text" name="nome" id="nome" maxlength="100" placeholder="Digite o nome do usuário" required>

                <label for="cpf">CPF</label>
                <input type="text" name="cpf" id="cpf" maxlength="14" placeholder="000.000.000-00" required>

                <label for="data_nascimento">Data Nascimento</label>
                <input type="date" name="data_nascimento" id="data_nascimento" required>

                <label for="genero">Genêro</label>
                <select name="genero" id="genero" required>
                    <option value="">Selecione...</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Feminino">Feminino</option>
                    <option value="Não-binário">Não-binário</option>
                    <option value="Outro">Outro</option>
                    <option value="Prefiro não informar">Prefiro não informar</option>
                </select>

                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" maxlength="20" placeholder="(11) 99999-9999" required>


                <label for="email">Email</label>
                <input type="email" name="email" id="email" maxlength="100" placeholder="ex.: administrador@email.com" required>

                <label for="cargo_id">Cargo</label>
                <select name="cargo_id" id="cargo_id" required>
                    <option value="">Selecione...</option>
                    <?php while($cargo = $result->fetch_assoc()): ?>
                        <option value="<?= $cargo['id'] ?>"><?= htmlspecialchars($cargo['nome']) ?></option>
                    <?php endwhile; ?>
                </select>

                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha" minlength="6" placeholder="Digite uma senha" autocomplete="new-password" required>

                <label for="confirmar_senha">Confirmar senha</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" minlength="6" placeholder="Confirme a senha" autocomplete="new-password" required>

                <button type="submit">Salvar Funcionário</button>
            </form>
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>