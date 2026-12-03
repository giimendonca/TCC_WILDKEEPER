<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$feedbackCadastro = $_SESSION['feedback_cadastro'] ?? null;
$feedbackLogin = $_SESSION['feedback_login'] ?? null;
unset($_SESSION['feedback_cadastro'], $_SESSION['feedback_login']);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <?php include "../includes/header.php" ?>
    <main>
        <section id="hero">
            <h1>Bem-vindo de volta!</h1>
            <p>Faça login para acessar o sistema.</p>
        </section>
        <?php
        $feedbackExibido = is_array($feedbackLogin) && !empty($feedbackLogin['mensagem']) ? $feedbackLogin : $feedbackCadastro;
        ?>
        <section id="login">
        <?php if (is_array($feedbackExibido) && !empty($feedbackExibido['mensagem'])): ?>
            <div class="alerta-formulario <?= ($feedbackExibido['tipo'] ?? '') === 'sucesso' ? 'alerta-sucesso' : 'alerta-erro' ?>" role="alert" aria-live="polite">
                <i class="fa-solid <?= ($feedbackExibido['tipo'] ?? '') === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" aria-hidden="true"></i>
                <span><?= htmlspecialchars($feedbackExibido['mensagem'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>
            <form action="verificar_login.php" method="post">
                <fieldset>
                    <legend>Login</legend>

                    <div class="campo">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Digite seu email" autocomplete="email" required>
                    </div>

                    <div class="campo">
                        <label for="senha">Senha</label>
                        <div class="senha-controle">
                            <input type="password" name="senha" id="senha" placeholder="Digite sua senha" autocomplete="current-password" required>
                            <button type="button" class="toggle-senha" id="toggleSenha" aria-label="Mostrar senha" aria-pressed="false">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="links">
                        <div class="lembrar">
                            <input type="checkbox" name="lembre" id="lembre">
                            <label for="lembre">Lembrar-me</label>
                        </div>

                        <a href="recuperar_senha.php">Esqueceu sua senha?</a>
                    </div>

                    <button type="submit">Entrar</button>
                </fieldset>
            </form>
        </section>
        <section id="cadastrar">
            <h2>Ainda não possui uma instituição?</h2>
            <a href="../setup/instituicao.php">Cadastrar Instituição</a>
        </section>
    </main>
    <?php include "../includes/footer.php" ?>
    <script>
        const campoSenha = document.getElementById("senha");
        const botaoSenha = document.getElementById("toggleSenha");
        const iconeSenha = botaoSenha.querySelector("i");

        botaoSenha.addEventListener("click", () => {
            const mostrarSenha = campoSenha.type === "password";
            campoSenha.type = mostrarSenha ? "text" : "password";
            iconeSenha.classList.toggle("fa-eye", !mostrarSenha);
            iconeSenha.classList.toggle("fa-eye-slash", mostrarSenha);
            botaoSenha.setAttribute("aria-label", mostrarSenha ? "Ocultar senha" : "Mostrar senha");
            botaoSenha.setAttribute("aria-pressed", String(mostrarSenha));
        });
    </script>
    <script src="/TCC_WILDKEEPER/assets/js/navbar.js"></script>
</body>

</html>