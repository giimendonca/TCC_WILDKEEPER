document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("formularioInstituicao");
    if (!form) return;

    const etapas = [...form.querySelectorAll("[data-etapa]")];
    const indicadores = [...document.querySelectorAll("[data-indicador]")];
    const linhas = [...document.querySelectorAll(".progresso-linha span")];
    const voltar = document.getElementById("botaoVoltar");
    const proximo = document.getElementById("botaoProximo");
    const cadastrar = document.getElementById("botaoCadastrar");
    const cep = document.getElementById("cep");
    const mensagemCep = document.getElementById("mensagemCep");
    const senha = document.getElementById("senha");
    const confirmarSenha = document.getElementById("confirmar_senha");
    const mensagemSenha = document.getElementById("mensagemSenha");
    let etapaAtual = 0;
    let consultaCepAtual = 0;

    function mostrarEtapa(indice) {
        etapaAtual = indice;
        etapas.forEach((etapa, i) => {
            const ativa = i === indice;
            etapa.hidden = !ativa;
            etapa.classList.toggle("ativa", ativa);
        });
        indicadores.forEach((indicador, i) => {
            indicador.classList.toggle("ativa", i === indice);
            indicador.classList.toggle("concluida", i < indice);
            indicador.querySelector("span").innerHTML = i < indice ? '<i class="fa-solid fa-check"></i>' : String(i + 1);
        });
        linhas.forEach((linha, i) => linha.style.width = i < indice ? "100%" : "0");
        voltar.hidden = indice === 0;
        proximo.hidden = indice === etapas.length - 1;
        cadastrar.hidden = indice !== etapas.length - 1;
        document.querySelector(".cadastro-card").scrollIntoView({ behavior: "smooth", block: "start" });
    }

    function validarEtapa(indice) {
        const campos = [...etapas[indice].querySelectorAll("input, select")];
        for (const campo of campos) {
            campo.classList.remove("invalido");
            if (!campo.checkValidity()) {
                campo.classList.add("invalido");
                campo.reportValidity();
                campo.focus();
                return false;
            }
        }
        if (indice === 2 && senha.value !== confirmarSenha.value) {
            mensagemSenha.textContent = "As senhas informadas não coincidem.";
            confirmarSenha.classList.add("invalido");
            confirmarSenha.focus();
            return false;
        }
        if (indice === 2) mensagemSenha.textContent = "";
        return true;
    }

    proximo.addEventListener("click", () => {
        if (validarEtapa(etapaAtual)) mostrarEtapa(etapaAtual + 1);
    });
    voltar.addEventListener("click", () => mostrarEtapa(etapaAtual - 1));

    form.addEventListener("input", event => {
        if (event.target.matches("input, select")) event.target.classList.remove("invalido");
        if (event.target === senha || event.target === confirmarSenha) {
            mensagemSenha.textContent = "";
            confirmarSenha.classList.remove("invalido");
        }
    });

    form.addEventListener("submit", event => {
        if (!validarEtapa(2)) {
            event.preventDefault();
            return;
        }
        const aceite = document.getElementById("aceite");
        if (!aceite.checked) {
            event.preventDefault();
            aceite.reportValidity();
            aceite.focus();
        }
    });

    function somenteNumeros(valor) { return valor.replace(/\D/g, ""); }
    function mascara(valor, padrao) {
        let numeros = somenteNumeros(valor);
        let resultado = "";
        let indice = 0;
        for (const caractere of padrao) {
            if (caractere === "0") {
                if (indice >= numeros.length) break;
                resultado += numeros[indice++];
            } else {
                if (indice >= numeros.length) break;
                resultado += caractere;
            }
        }
        return resultado;
    }
    function aplicarMascara(id, padrao) {
        const campo = document.getElementById(id);
        campo.addEventListener("input", () => {
            const inicio = campo.selectionStart;
            const anterior = campo.value;
            campo.value = mascara(campo.value, padrao);
            const diferenca = campo.value.length - anterior.length;
            const posicao = Math.max(0, (inicio || campo.value.length) + diferenca);
            campo.setSelectionRange(posicao, posicao);
        });
    }
    aplicarMascara("cnpj", "00.000.000/0000-00");
    aplicarMascara("cpf", "000.000.000-00");
    aplicarMascara("telefone_instituicao", "(00) 00000-0000");
    aplicarMascara("telefone_adm", "(00) 00000-0000");
    aplicarMascara("cep", "00000-000");

    async function buscarCep() {
        const numeros = somenteNumeros(cep.value);
        if (numeros.length !== 8) {
            mensagemCep.textContent = "Digite os oito números do CEP para buscar o endereço.";
            mensagemCep.className = "mensagem-cep";
            return;
        }
        const consulta = ++consultaCepAtual;
        mensagemCep.textContent = "Consultando endereço...";
        mensagemCep.className = "mensagem-cep carregando";
        try {
            const resposta = await fetch("https://viacep.com.br/ws/" + numeros + "/json/");
            if (!resposta.ok) throw new Error("Falha na consulta");
            const dados = await resposta.json();
            if (consulta !== consultaCepAtual) return;
            if (dados.erro) {
                mensagemCep.textContent = "CEP não encontrado. Confira os números ou preencha o endereço manualmente.";
                mensagemCep.className = "mensagem-cep erro";
                return;
            }
            document.getElementById("rua").value = dados.logradouro || "";
            document.getElementById("bairro").value = dados.bairro || "";
            document.getElementById("cidade").value = dados.localidade || "";
            document.getElementById("estado").value = dados.uf || "";
            mensagemCep.textContent = "Endereço localizado! Confira os dados e informe o número do imóvel.";
            mensagemCep.className = "mensagem-cep sucesso";
        } catch (erro) {
            if (consulta !== consultaCepAtual) return;
            mensagemCep.textContent = "Não foi possível consultar o CEP agora. Você pode preencher o endereço manualmente.";
            mensagemCep.className = "mensagem-cep erro";
        }
    }
    cep.addEventListener("blur", buscarCep);
    cep.addEventListener("change", buscarCep);
    cep.addEventListener("input", () => {
        if (somenteNumeros(cep.value).length < 8) {
            consultaCepAtual++;
            mensagemCep.textContent = "Digite os oito números do CEP para buscar o endereço.";
            mensagemCep.className = "mensagem-cep";
        }
    });

    mostrarEtapa(0);
});