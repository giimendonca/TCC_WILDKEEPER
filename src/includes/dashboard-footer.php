<footer class="footer">
    <div class="footer-conteudo">
        <div class="footer-sobre">
            <h2>WildKeeper</h2>
            <p>Sistema de gerenciamento de instituições zoológicas.</p>
        </div>
        <div class="footer-autoria">
            <h3>Desenvolvido por</h3>
            <p>Giovana Mendonça e Giovana Ramos</p>
            <p>Curso Técnico em Desenvolvimento de Sistemas</p>
        </div>
        <div class="footer-links">
            <h3>Links úteis</h3>
            <a href="/TCC_WILDKEEPER/src/politicas/politica-de-privacidade.php">Política de Privacidade</a>
            <a href="/TCC_WILDKEEPER/src/politicas/politica-de-cookies.php">Política de Cookies</a>
            <a href="/TCC_WILDKEEPER/src/politicas/termos-de-uso.php">Termos de Uso</a>
            <a href="https://github.com/giimendonca/TCC_WILDKEEPER" target="_blank" rel="noopener noreferrer">GitHub</a>
        </div>
    </div>
    <div class="footer-final">
        <p>&copy; <?= date('Y') ?> WildKeeper. Todos os direitos reservados.</p>
    </div>
</footer>

<link rel="stylesheet" href="/TCC_WILDKEEPER/assets/css/aviso-privacidade.css">
<aside class="aviso-privacidade" id="aviso-privacidade" role="dialog" aria-labelledby="titulo-aviso-privacidade" aria-describedby="texto-aviso-privacidade" hidden>
    <div class="aviso-privacidade-cabecalho">
        <span class="aviso-privacidade-marca"><i class="fa-solid fa-leaf" aria-hidden="true"></i> WildKeeper</span>
        <button type="button" class="aviso-privacidade-fechar" id="fechar-aviso-privacidade" aria-label="Fechar aviso"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <h2 id="titulo-aviso-privacidade">Sua privacidade importa!</h2>
    <p id="texto-aviso-privacidade">O WildKeeper utiliza cookies essenciais para manter sua sessão e permitir o funcionamento seguro do sistema. Não utilizamos cookies de publicidade ou rastreamento nesta versão.</p>
    <nav class="aviso-privacidade-links" aria-label="Documentos de privacidade">
        <a href="/TCC_WILDKEEPER/src/politicas/politica-de-privacidade.php">Política de Privacidade</a>
        <a href="/TCC_WILDKEEPER/src/politicas/politica-de-cookies.php">Política de Cookies</a>
    </nav>
    <button type="button" class="aviso-privacidade-acao" id="fechar-aviso-privacidade-acao" onclick="document.getElementById('fechar-aviso-privacidade').click()">Entendi</button>
</aside>
<script src="/TCC_WILDKEEPER/assets/js/aviso-privacidade.js"></script>