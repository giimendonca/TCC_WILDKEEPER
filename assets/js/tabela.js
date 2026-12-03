document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('form[data-filtros-tabela]');
    const tabela = document.querySelector('#tabela');
    if (!formulario || !tabela) return;

    const corpo = tabela.querySelector('tbody');
    const linhas = Array.from(corpo.querySelectorAll('tr')).filter(linha => !linha.querySelector('[colspan]'));
    const campos = Array.from(formulario.querySelectorAll('input:not([type="submit"]):not([type="button"]), select'));
    const ordemOriginal = new Map(linhas.map((linha, indice) => [linha, indice]));
    const itensPorPagina = 10;
    let paginaAtual = 1;
    let linhasFiltradas = [...linhas];

    const normalizar = valor => (valor ?? '').toString().trim().toLocaleLowerCase('pt-BR');

    function valorCelula(linha, campo) {
        const celula = linha.querySelector('[data-campo="' + campo + '"]');
        return celula ? (celula.dataset.valor ?? celula.textContent.trim()) : '';
    }

    function ordenarLinhas() {
        const estoque = formulario.querySelector('[name="estoque"]')?.value ?? '';
        const vencimento = formulario.querySelector('[name="vencimento"]')?.value ?? '';
        const ordenacoes = [];
        if (estoque) ordenacoes.push({ campo: 'estoque', direcao: estoque === 'maior' ? -1 : 1, tipo: 'numero' });
        if (vencimento) ordenacoes.push({ campo: 'vencimento', direcao: vencimento === 'proximo' ? 1 : -1, tipo: 'texto' });

        linhasFiltradas.sort((a, b) => {
            for (const ordem of ordenacoes) {
                const va = valorCelula(a, ordem.campo), vb = valorCelula(b, ordem.campo);
                const comparacao = ordem.tipo === 'numero' ? (Number(va) || 0) - (Number(vb) || 0) : va.localeCompare(vb);
                if (comparacao) return comparacao * ordem.direcao;
            }
            return ordemOriginal.get(a) - ordemOriginal.get(b);
        });
        linhasFiltradas.forEach(linha => corpo.appendChild(linha));
    }

    const paginacao = document.createElement('div');
    paginacao.className = 'paginacao-tabela';
    paginacao.setAttribute('aria-label', 'Paginação da tabela');
    const info = document.createElement('span');
    info.className = 'paginacao-info';
    const acoes = document.createElement('div');
    acoes.className = 'paginacao-acoes';
    paginacao.append(info, acoes);
    tabela.insertAdjacentElement('afterend', paginacao);

    function renderizarPaginacao() {
        const total = linhasFiltradas.length;
        const totalPaginas = Math.max(1, Math.ceil(total / itensPorPagina));
        paginaAtual = Math.min(paginaAtual, totalPaginas);
        const inicio = total ? (paginaAtual - 1) * itensPorPagina : 0;
        const fim = Math.min(inicio + itensPorPagina, total);
        linhas.forEach(linha => linha.hidden = true);
        linhasFiltradas.slice(inicio, fim).forEach(linha => linha.hidden = false);
        info.textContent = total ? 'Exibindo ' + (inicio + 1) + ' a ' + fim + ' de ' + total + ' registros' : 'Nenhum registro encontrado';
        acoes.replaceChildren();

        function botao(texto, destino, desabilitado, atual = false) {
            const elemento = document.createElement('button');
            elemento.type = 'button';
            elemento.textContent = texto;
            elemento.disabled = desabilitado;
            if (atual) elemento.setAttribute('aria-current', 'page');
            elemento.addEventListener('click', () => { paginaAtual = destino; renderizarPaginacao(); });
            acoes.appendChild(elemento);
        }

        botao('Anterior', paginaAtual - 1, paginaAtual === 1);
        for (let p = 1; p <= totalPaginas; p++) {
            if (totalPaginas > 7 && p > 2 && p < totalPaginas - 1 && Math.abs(p - paginaAtual) > 1) {
                if (p === 3 || p === totalPaginas - 2) {
                    const reticencias = document.createElement('span');
                    reticencias.textContent = '…';
                    acoes.appendChild(reticencias);
                }
                continue;
            }
            botao(String(p), p, false, p === paginaAtual);
        }
        botao('Próxima', paginaAtual + 1, paginaAtual === totalPaginas);
        paginacao.hidden = total <= itensPorPagina;
    }

    function aplicarFiltros() {
        const filtros = campos.filter(campo => campo.value !== '')
            .filter(campo => !['estoque', 'vencimento'].includes(campo.name));
        linhasFiltradas = linhas.filter(linha => filtros.every(filtro => {
            const nomes = filtro.dataset.campos ? filtro.dataset.campos.split(',').map(n => n.trim()) : [filtro.name];
            return nomes.some(nome => {
                const valor = valorCelula(linha, nome);
                const busca = normalizar(filtro.value);
                if (filtro.type === 'date') return valor.slice(0, 10) === filtro.value;
                if (filtro.type === 'number') return Number(valor) >= Number(filtro.value);
                if (filtro.tagName === 'SELECT') return normalizar(valor) === busca;
                return normalizar(valor).includes(busca);
            });
        }));
        ordenarLinhas();
        paginaAtual = 1;
        renderizarPaginacao();

        let aviso = corpo.querySelector('[data-sem-resultados]');
        if (!linhasFiltradas.length && linhas.length) {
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
        } else if (aviso) aviso.hidden = true;
    }

    campos.forEach(campo => {
        const evento = campo.tagName === 'SELECT' || campo.type === 'date' ? 'change' : 'input';
        campo.addEventListener(evento, aplicarFiltros);
        if (evento === 'change') campo.addEventListener('input', aplicarFiltros);
    });

    formulario.addEventListener('submit', evento => { evento.preventDefault(); aplicarFiltros(); });
    formulario.querySelector('[data-limpar-filtros]')?.addEventListener('click', () => {
        campos.forEach(campo => campo.value = campo.dataset.valorInicial ?? '');
        window.history.replaceState({}, document.title, window.location.pathname);
        aplicarFiltros();
    });

    aplicarFiltros();
});
