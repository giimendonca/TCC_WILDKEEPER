<?php require_once __DIR__ . '/csrf.php'; ?>
<header class="header">
    <div class="header-esquerda">
        <a href="/TCC_WILDKEEPER/src/dashboard/index.php" class="logo">
            <img src="/TCC_WILDKEEPER/assets/img/icon_wildkeeper.webp" alt="Logo do WildKeeper">
            <span>WildKeeper</span>
        </a>
        <button type="button" class="botao-hamburguer" aria-label="Abrir menu de navegação" aria-expanded="false" aria-controls="navegacao-principal">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav class="navegacao" id="navegacao-principal">
            <a href="/TCC_WILDKEEPER/src/dashboard/index.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <div class="menu">
                <button type="button" class="menu-botao" aria-expanded="false" aria-controls="menu-conteudo-principal">Menu</button>

                <div class="menu-conteudo" id="menu-conteudo-principal">
                    <?php if (nivelMinimo(100)): ?>
                        <a href="/TCC_WILDKEEPER/src/funcionarios/index.php"><i class="fa-solid fa-users"></i> Funcionários</a>
                        <a href="/TCC_WILDKEEPER/src/instituicao/index.php"><i class="fa-solid fa-house"></i> Minha Instituição</a>
                    <?php endif; ?>

                    <?php if (nivelMinimo(60)): ?>
                        <a href="/TCC_WILDKEEPER/src/consultas/index.php"><i class="fa-solid fa-hospital"></i> Consultas</a>
                        <a href="/TCC_WILDKEEPER/src/vacinas/index.php"><i class="fa-solid fa-syringe"></i> Vacinas</a>
                        <a href="/TCC_WILDKEEPER/src/medicamentos/index.php"><i class="fa-solid fa-kit-medical"></i> Medicamentos</a>
                    <?php endif; ?>

                    <?php if (nivelMinimo(40)): ?>
                        <a href="/TCC_WILDKEEPER/src/habitats/index.php"><i class="fa-solid fa-signs-post"></i> Habitats</a>
                        <a href="/TCC_WILDKEEPER/src/especies/index.php"><i class="fa-solid fa-shield-dog"></i> Espécies</a>
                    <?php endif; ?>

                    <?php if (nivelMinimo(20)): ?>
                        <a href="/TCC_WILDKEEPER/src/animais/index.php"><i class="fa-solid fa-paw"></i> Animais</a>
                        <a href="/TCC_WILDKEEPER/src/eventos/index.php"><i class="fa-solid fa-calendar"></i> Eventos</a>
                    <?php endif; ?>

                </div>
            </div>
        </nav>
    </div>

    <div class="header-direita">
        <a class="instituicao" href="<?= nivelMinimo(100) ? '/TCC_WILDKEEPER/src/instituicao/index.php' : '/TCC_WILDKEEPER/src/dashboard/index.php' ; ?>"><?= htmlspecialchars($_SESSION['instituicao_nome']) ?></a>

        <div class="usuario">
            <a class="usuario-nome" href="/TCC_WILDKEEPER/src/perfil/index.php"><?= htmlspecialchars($_SESSION['nome']) ?> <i class="fa-solid fa-circle-user"></i></a>
            <a class="usuario-cargo" href="/TCC_WILDKEEPER/src/perfil/index.php"><?= htmlspecialchars($_SESSION['cargo_nome']) ?></a>
        </div>
    </div>


    <form action="/TCC_WILDKEEPER/src/auth/logout.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
        <button type="submit" class="sair"><i class="fa-solid fa-right-from-bracket"></i>Sair</button>
    </form>
</header>

<script>
(() => {
    const inicializarHeader = () => {
        const header = document.querySelector(".header");
        const botaoHamburguer = document.querySelector(".botao-hamburguer");
        const navegacao = document.querySelector(".navegacao");
        const menu = document.querySelector(".menu");
        const botaoMenu = document.querySelector(".menu-botao");

        if (!header || !botaoHamburguer || !navegacao) return;

        const fecharNavegacao = () => {
            header.classList.remove("navegacao-aberta");
            botaoHamburguer.setAttribute("aria-expanded", "false");
            botaoHamburguer.setAttribute("aria-label", "Abrir menu de navegação");
        };

        botaoHamburguer.addEventListener("click", () => {
            const aberto = !header.classList.contains("navegacao-aberta");
            header.classList.toggle("navegacao-aberta", aberto);
            botaoHamburguer.setAttribute("aria-expanded", String(aberto));
            botaoHamburguer.setAttribute("aria-label", aberto ? "Fechar menu de navegação" : "Abrir menu de navegação");
        });

        if (menu && botaoMenu) {
            botaoMenu.addEventListener("click", () => {
                const aberto = !menu.classList.contains("menu-aberto");
                menu.classList.toggle("menu-aberto", aberto);
                botaoMenu.setAttribute("aria-expanded", String(aberto));
            });
        }

        navegacao.querySelectorAll("a").forEach(link => link.addEventListener("click", fecharNavegacao));

        document.addEventListener("keydown", evento => {
            if (evento.key !== "Escape") return;
            fecharNavegacao();
            menu?.classList.remove("menu-aberto");
            botaoMenu?.setAttribute("aria-expanded", "false");
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth > 768) {
                fecharNavegacao();
                menu?.classList.remove("menu-aberto");
                botaoMenu?.setAttribute("aria-expanded", "false");
            }
        });
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", inicializarHeader, { once: true });
    } else {
        inicializarHeader();
    }
})();
</script>
