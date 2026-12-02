<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Cookies | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/politicas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <?php include "../includes/header.php"; ?>
    <main class="pagina-politica">
        <a class="voltar" href="../index.php"><i class="fa-solid fa-arrow-left"></i> Voltar ao início</a>
        <span class="etiqueta"><i class="fa-solid fa-cookie-bite"></i> TRANSPARÊNCIA DIGITAL</span>
        <h1>Política de Cookies</h1>
        <p class="atualizacao">Última atualização: 1º de dezembro de 2026</p>
        <p>Esta página explica como o WildKeeper utiliza cookies e recursos semelhantes durante a navegação.</p>

        <h2>1. O que são cookies?</h2>
        <p>Cookies são pequenos arquivos armazenados pelo navegador que permitem, por exemplo, manter uma sessão ativa entre diferentes páginas de um site.</p>

        <h2>2. Cookies utilizados pelo WildKeeper</h2>
        <p>De acordo com a implementação atual do projeto, o WildKeeper utiliza o mecanismo de sessão do PHP para manter o usuário autenticado e permitir o funcionamento das áreas restritas. O navegador recebe o identificador da sessão, normalmente por meio do cookie padrão <code>PHPSESSID</code>, salvo se o servidor estiver configurado com outro nome.</p>
        <p>Esse recurso é necessário para autenticação e continuidade da navegação. A sessão é administrada pelo servidor e seu encerramento depende das configurações de expiração e do fluxo de logout.</p>

        <h2>3. Cookies de análise e publicidade</h2>
        <p>O projeto não declara utilizar cookies próprios de publicidade, rastreamento ou análise de comportamento. Caso ferramentas externas desse tipo sejam adicionadas futuramente, esta política deverá ser revisada para identificá-las e explicar suas finalidades.</p>

        <h2>4. Aviso de privacidade no navegador</h2>
        <p>O WildKeeper pode utilizar o armazenamento local do navegador (<code>localStorage</code>) para lembrar que o aviso informativo de privacidade já foi exibido naquele navegador. Esse registro não é um cookie e não mantém a sessão do usuário.</p>

        <h2>5. Como gerenciar cookies?</h2>
        <p>O usuário pode consultar as configurações de privacidade do próprio navegador para visualizar ou remover cookies. A remoção do cookie de sessão pode encerrar a autenticação e exigir um novo login. Bloquear cookies essenciais pode impedir o funcionamento correto das áreas restritas.</p>

        <h2>6. Atualizações e contato</h2>
        <p>Esta política deverá ser atualizada sempre que novas tecnologias de armazenamento ou cookies forem incorporadas. Dúvidas sobre o projeto podem ser encaminhadas para <a href="mailto:wildkeeper@email.com">wildkeeper@email.com</a>.</p>
        <div class="nota-politica"><i class="fa-solid fa-circle-info"></i>
            <p><strong>Importante:</strong> esta descrição considera a configuração atual conhecida do projeto. O nome e os atributos efetivos do cookie de sessão dependem da configuração do PHP e do servidor. Antes de uma implantação real, confira esses valores e revise esta política.</p>
        </div>
    </main>

    <script src="../../assets/js/navbar.js"></script>
    <?php include "../includes/footer.php"; ?>
</body>

</html>