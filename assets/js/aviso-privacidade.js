document.addEventListener("DOMContentLoaded", () => {
    const aviso = document.querySelector("#aviso-privacidade");
    const fechar = document.querySelector("#fechar-aviso-privacidade");
    const chave = "wildkeeper_aviso_privacidade_v1";

    if (!aviso || !fechar) return;

    try {
        if (localStorage.getItem(chave) === "exibido") return;
        aviso.hidden = false;

        fechar.addEventListener("click", () => {
            aviso.hidden = true;
            localStorage.setItem(chave, "exibido");
        });
    } catch (erro) {
        // Se o navegador bloquear o armazenamento local, o aviso continua disponível.
        aviso.hidden = false;
        fechar.addEventListener("click", () => {
            aviso.hidden = true;
        });
    }
});