document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('form[data-filtros-tabela]');
    const tabela = document.querySelector('#tabela');

    if (!formulario || !tabela) return;

    const corpo = tabela.querySelector('tbody');
    const linhas = Array.from(corpo.querySelectorAll('tr')).filter(linha => !linha.querySelector('[colspan]'));
    const campos = Array.from(formulario.querySelectorAll('input:not([type="submit"]):not([type="button"]), select'));
    const ordemOriginal = new Map(linhas.map((linha, indice) => [linha, indice]));

    const normalizar = valor => (valor ?? '').toString().trim().toLocaleLowerCase('pt-BR');

    function valorCelula(linha, campo) {
        const celula = linha.querySelector('[data-campo="' + campo + '"]');
        if (!celula) return '';
        return celula.dataset.valor ?? celula.textContent.trim();
    }

    function ordenarLinhas() {
        const estoque = formulario.querySelector('[name="estoque"]')?.value ?? '';
        const vencimento = formulario.querySelector('[name="vencimento"]')?.value ?? '';
        const ordenacoes = [];

        if (estoque) ordenacoes.push({ campo: 'estoque', direcao: estoque === 'maior' ? -1 : 1, tipo: 'numero' });
        if (vencimento) ordenacoes.push({ campo: 'vencimento', direcao: vencimento === 'proximo' ? 1 : -1, tipo: 'texto' });
        if (!ordenacoes.length) {
            [...linhas].sort((a, b) => ordemOriginal.get(a) - ordemOriginal.get(b)).forEach(linha => corpo.appendChild(linha));
            return;
        }

        const ordenadas = [...linhas].sort((a, b) => {
            for (const ordem of ordenacoes) {
                const valorA = valorCelula(a, ordem.campo);
                const valorB = valorCelula(b, ordem.campo);
                const comparacao = ordem.tipo === 'numero'
                    ? (Number(valorA) || 0) - (Number(valorB) || 0)
                    : valorA.localeCompare(valorB);
                if (comparacao !== 0) return comparacao * ordem.direcao;
            }
            return 0;
        });

        ordenadas.forEach(linha => corpo.appendChild(linha));
    }

    function aplicarFiltros() {
        const filtros = campos.filter(campo => campo.value !== '')
            .filter(campo => !['estoque', 'vencimento'].includes(campo.name));

        let quantidadeVisivel = 0;

        linhas.forEach(linha => {
            const corresponde = filtros.every(filtro => {
                const nomesCampos = filtro.dataset.campos
                    ? filtro.dataset.campos.split(',').map(nome => nome.trim())
                    : [filtro.name];

                return nomesCampos.some(nomeCampo => {
                    const valorLinha = valorCelula(linha, nomeCampo);
                    const valorFiltro = normalizar(filtro.value);

                    if (filtro.type === 'date') return valorLinha.slice(0, 10) === filtro.value;
                    if (filtro.type === 'number') return Number(valorLinha) >= Number(filtro.value);
                    if (filtro.tagName === 'SELECT') return normalizar(valorLinha) === valorFiltro;
                    return normalizar(valorLinha).includes(valorFiltro);
                });
            });

            linha.hidden = !corresponde;
            if (corresponde) quantidadeVisivel++;
        });

        ordenarLinhas();

        let aviso = corpo.querySelector('[data-sem-resultados]');
        if (quantidadeVisivel === 0 && linhas.length > 0) {
            if (!aviso) {
                aviso = document.createElement('tr');
                aviso.dataset.semResultados = 'true';
                const celula = document.createElement('td');
                celula.colSpan = tabela.querySelectorAll('thead th').length || 1;
                celula.textContent = 'Nenhum registro corresponde aos filtros selecionados.';
                aviso.appendChild(celula);
                corpo.appendChild(aviso);
            }
            aviso.hidden = false;
        } else if (aviso) {
            aviso.hidden = true;
        }
    }

    campos.forEach(campo => {
        const evento = campo.tagName === 'SELECT' || campo.type === 'date' ? 'change' : 'input';
        campo.addEventListener(evento, aplicarFiltros);
        if (evento === 'change') campo.addEventListener('input', aplicarFiltros);
    });

    formulario.addEventListener('submit', evento => {
        evento.preventDefault();
        aplicarFiltros();
    });

    formulario.querySelector('[data-limpar-filtros]')?.addEventListener('click', () => {
        campos.forEach(campo => campo.value = campo.dataset.valorInicial ?? '');
        window.history.replaceState({}, document.title, window.location.pathname);
        aplicarFiltros();
    });

    aplicarFiltros();
});