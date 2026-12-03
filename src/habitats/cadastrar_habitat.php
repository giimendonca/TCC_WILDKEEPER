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
requireNivel(40);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Habitat | WildKeeper</title>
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
            <h1>Novo Habitat</h1>

            <form action="salvar_habitat.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">


                <label for="nome">Nome do Habitat</label>
                <input type="text" name="nome" id="nome" maxlength="50" placeholder="Digite o nome do habitat" required>

                <label for="descricao">Descrição</laøbel>
                <textarea name="descricao" id="descricao" required></textarea>

                <label for="bioma">Bioma</label>
                <input type="text" name="bioma" id="bioma" maxlength="50" placeholder="Digite o nome do bioma" required>

                <label for="temperatura">Temperatura (°C)</label>
                <input type="number" name="temperatura" id="temperatura" step="0.01" placeholder="Digite a temperatura em graus Celsius" required>

                <label for="umidade">Umidade Relativa do Ar (%)</label>
                <input type="number" name="umidade" id="umidade" step="0.01" min="0" max="100" placeholder="Digite a umidade em porcentagem" required>

                <label for="capacidade">Capacidade (animais)</label>
                <input type="number" name="capacidade" id="capacidade" step="1" min="1" placeholder="Digite a capacidade máxima" required>

                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Selecione</option>
                    <option value="Ativo">Ativo</option>
                    <option value="Em manutenção">Em manutenção</option>
                    <option value="Interditado">Interditado</option>
                </select>

                <button type="submit">Salvar Habitat</button>
            </form>
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>
</body>

</html>