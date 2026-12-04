<?php
// Tela compartilhada para respostas de acesso não autorizado (HTTP 403).
http_response_code(403);

$dashboardUrl = '/TCC_WILDKEEPER/src/dashboard/index.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Acesso não autorizado | WildKeeper</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; padding: 24px; display: grid; place-items: center; background: #f1f5f3; color: #263238; font-family: Arial, Helvetica, sans-serif; }
        .pagina-erro { width: min(100%, 620px); overflow: hidden; background: #fff; border: 2px solid #cbd8ce; border-radius: 18px; box-shadow: 0 12px 34px rgba(38, 50, 56, .10); }
        .cabecalho { display: flex; align-items: center; gap: 12px; padding: 20px 28px; background: #263238; color: #fff; }
        .marca-icone { width: 42px; height: 42px; display: grid; place-items: center; border: 2px solid #81c784; border-radius: 12px; color: #a5d6a7; font-size: 23px; font-weight: 700; }
        .marca-nome { margin: 0; font-size: 21px; font-weight: 700; letter-spacing: .2px; }
        .conteudo { padding: 42px 36px 36px; text-align: center; }
        .icone-alerta { width: 82px; height: 82px; display: grid; place-items: center; margin: 0 auto 22px; border: 3px solid #e5a33b; border-radius: 50%; background: #fff6e8; color: #a96000; font-size: 39px; font-weight: 700; }
        h1 { margin: 0 0 14px; color: #263238; font-size: clamp(24px, 5vw, 31px); line-height: 1.2; }
        .mensagem { max-width: 455px; margin: 0 auto; color: #455a64; font-size: 16px; line-height: 1.65; }
        .orientacao { margin: 18px 0 28px; padding: 14px 16px; border-left: 4px solid #81c784; border-radius: 7px; background: #f1f8f2; color: #385342; font-size: 14px; line-height: 1.55; text-align: left; }
        .botao-voltar { min-height: 48px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 12px 22px; border: 2px solid #1b5e20; border-radius: 9px; background: #2e7d32; color: #fff; font-size: 15px; font-weight: 700; text-decoration: none; transition: background .2s, transform .2s; }
        .botao-voltar:hover, .botao-voltar:focus-visible { background: #1b5e20; transform: translateY(-1px); outline: 3px solid #a5d6a7; outline-offset: 3px; }
        .codigo { margin: 26px 0 0; color: #607d8b; font-size: 12px; font-weight: 700; letter-spacing: .8px; }
        @media (max-width: 480px) { body { padding: 14px; } .cabecalho { padding: 17px 20px; } .conteudo { padding: 32px 22px 28px; } .mensagem { font-size: 15px; } }
    </style>
</head>
<body>
    <main class="pagina-erro" aria-labelledby="titulo-erro">
        <header class="cabecalho">
            <span class="marca-icone" aria-hidden="true">W</span>
            <p class="marca-nome">WildKeeper</p>
        </header>
        <section class="conteudo">
            <div class="icone-alerta" aria-hidden="true">!</div>
            <h1 id="titulo-erro">Acesso não autorizado</h1>
            <p class="mensagem">Seu perfil de usuário não possui permissão para acessar esta página ou funcionalidade.</p>
            <div class="orientacao">Se você acredita que deveria ter acesso, entre em contato com o administrador da instituição para verificar suas permissões.</div>
            <a class="botao-voltar" href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>">&#8592; Voltar ao painel</a>
            <p class="codigo">ERRO 403 · ACESSO PROIBIDO</p>
        </section>
    </main>
</body>
</html>
<?php
exit;
