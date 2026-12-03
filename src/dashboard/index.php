<?php
include "../includes/funcoes.php";
include "../includes/conexao.php";
session_start();

include "../includes/autenticacao.php";

// Verifica se ja existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// ============================================================
// DADOS DA INSTITUIÇÃO
// ============================================================

$idInstituicao = $_SESSION['instituicao_id'];

// ============================================================
// COUNT DAS TABELAS
// ============================================================

// COUNT das tabelas protegidas por instituicao_id
$qtdAnimais = countTabela($conexao, "animais", $idInstituicao);
$qtdHabitats = countTabela($conexao, "habitats", $idInstituicao);
$qtdEventos = countTabela($conexao, "eventos", $idInstituicao);
$qtdFuncionarios = countTabela($conexao, "users", $idInstituicao);
$qtdMedicamentos = countTabela($conexao, "medicamentos", $idInstituicao);

// COUNT de especies (tabela global)
$qtdEspecies = countTabelaGlobal($conexao, 'especies');

// COUNT de consultas
$qtdConsultas = countEventos($conexao, 'tipo', 'Consulta', $idInstituicao);

// ============================================================
// DADOS DOS EVENTOS
// ============================================================

// COUNT de eventos por status
$qtdEventosAgendados = countEventos($conexao, 'status', "Agendado", $idInstituicao);
$qtdEventosAndamento = countEventos($conexao, 'status', "Em andamento", $idInstituicao);
$qtdEventosConcluidos = countEventos($conexao, 'status', "Concluído", $idInstituicao);
$qtdEventosCancelados = countEventos($conexao, 'status', "Cancelado", $idInstituicao);

// COUNT de eventos por tipo
$qtdEventosConsulta = countEventos($conexao, 'tipo', "Consulta", $idInstituicao);
$qtdEventosVacinacao = countEventos($conexao, 'tipo', "Vacinação", $idInstituicao);
$qtdEventosManutencao = countEventos($conexao, 'tipo', "Manutenção", $idInstituicao);
$qtdEventosTransferencia = countEventos($conexao, 'tipo', "Transferência", $idInstituicao);
$qtdEventosOutro = countEventos($conexao, 'tipo', "Outro", $idInstituicao);

// Data de hoje e amanhã para SELECT e COUNT de eventos nesse período
$dataHoje = date('Y-m-d 00:00:00');
$dataAmanha = date('Y-m-d 00:00:00', strtotime('+1 day'));

// COUNT de eventos no período
$qtdConsultasHoje = countEventosTipoPeriodo($conexao, 'tipo', 'Consulta', $dataHoje, $dataAmanha, $idInstituicao);
$qtdEventosHoje = countEventosPeriodo($conexao, $dataHoje, $dataAmanha, $idInstituicao);

// Dados dos gráficos de eventos
$eventosPorStatus = countEventosPorColuna($conexao, 'status', $idInstituicao);
$eventosPorTipo = countEventosPorColuna($conexao, 'tipo', $idInstituicao);
$eventosPorMes = countEventosPorMes($conexao, $idInstituicao);

// Próximos eventos
$proximosEventos = listarProximosEventos($conexao, $idInstituicao);

// ============================================================
// DADOS DOS MEDICAMENTOS
// ============================================================

// COUNT de medicamentos com estoque abaixo do limite
$qtdEstoqueBaixo = countMedicamentosEstoque($conexao, 5, $idInstituicao);

// COUNT de medicamentos sem estoque
$qtdSemEstoque = countMedicamentosSemEstoque($conexao, $idInstituicao);

// SELECT de medicamentos com estoque abaixo do limite
$medicamentosEstoqueBaixo = listarMedicamentosEstoqueBaixo($conexao, 5, $idInstituicao);

// ============================================================
// DADOS DOS ANIMAIS
// ============================================================

// COUNT de animais saudáveis
$qtdAnimaisSaudaveis = countAnimaisSaudaveis($conexao, $idInstituicao);

// COUNT de animais por situação de saúde
$animaisPorSaude = countAnimaisPorSaude($conexao, $idInstituicao);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>

    <main>
        <!-- ============================================================
             CABEÇALHO DO DASHBOARD
        ============================================================= -->

        <section id="hero">
            <div class="hero-conteudo">
                <div>
                    <h1>Dashboard</h1>
                    <p>Olá, <?= htmlspecialchars($_SESSION['nome']) ?>! Bem-vindo(a) novamente ao WildKeeper.</p>
                </div>
                <a href="gerar_relatorio.php" class="botao-relatorio">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    <span>Gerar relatório PDF</span>
                </a>
            </div>
        </section>

        <!-- ============================================================
             RESUMO
        ============================================================= -->

        <section id="resumo">
            <h2>Resumo</h2>

            <div class="resumos-container">
                <a href="../animais/index.php">
                    <article class="card-animais">
                        <span><i class="fa-solid fa-paw"></i> <?= htmlspecialchars($qtdAnimais) ?></span>
                        <h3>Animais</h3>
                    </article>
                </a>

                <a href="../especies/index.php">
                    <article class="card-especies">
                        <span><i class="fa-solid fa-shield-dog"></i> <?= htmlspecialchars($qtdEspecies) ?></span>
                        <h3>Espécies</h3>
                    </article>
                </a>

                <a href="../habitats/index.php">
                    <article class="card-habitats">
                        <span><i class="fa-solid fa-signs-post"></i> <?= htmlspecialchars($qtdHabitats) ?></span>
                        <h3>Habitats</h3>
                    </article>
                </a>

                <a href="../funcionarios/index.php">
                    <article class="card-funcionarios">
                        <span><i class="fa-solid fa-users"></i> <?= htmlspecialchars($qtdFuncionarios) ?></span>
                        <h3>Funcionários</h3>
                    </article>
                </a>

                <a href="../consultas/index.php">
                    <article class="card-consultas">
                        <span><i class="fa-solid fa-hospital"></i> <?= htmlspecialchars($qtdConsultas) ?></span>
                        <h3>Consultas</h3>
                    </article>
                </a>

                <a href="../eventos/index.php">
                    <article class="card-eventos">
                        <span><i class="fa-solid fa-calendar"></i> <?= htmlspecialchars($qtdEventos) ?></span>
                        <h3>Eventos</h3>
                    </article>
                </a>
            </div>
        </section>

        <!-- ============================================================
             SITUAÇÃO DOS EVENTOS
        ============================================================= -->

        <section id="eventos">
            <h2>Situação dos Eventos</h2>

            <div class="eventos-grid">
            <section class="bloco-eventos bloco-status">
                <h3>Eventos por Status</h3>

                <div class="eventos-status">
                    <div class="cards-eventos-container">
                        <article class="card-evento-status agendado">
                            <span><i class="fa-solid fa-calendar-day"></i> <?= htmlspecialchars($qtdEventosAgendados) ?></span>
                            <h4>Agendados</h4>
                        </article>
    
                        <article class="card-evento-status andamento">
                            <span><i class="fa-solid fa-calendar-minus"></i> <?= htmlspecialchars($qtdEventosAndamento) ?></span>
                            <h4>Em Andamento</h4>
                        </article>
    
                        <article class="card-evento-status concluido">
                            <span><i class="fa-solid fa-calendar-check"></i> <?= htmlspecialchars($qtdEventosConcluidos) ?></span>
                            <h4>Concluídos</h4>
                        </article>
    
                        <article class="card-evento-status cancelado">
                            <span><i class="fa-solid fa-calendar-xmark"></i> <?= htmlspecialchars($qtdEventosCancelados) ?></span>
                            <h4>Cancelados</h4>
                        </article>
                    </div>
    
                    <div class="grafico-container">
                        <canvas id="graficoEventosStatus"></canvas>
                    </div>
                </div>
            </section>

            <section class="bloco-eventos bloco-tipos">
                <h3>Eventos por Tipo</h3>

                <div class="cards-eventos-container">
                    <article class="card-evento-tipo consulta">
                        <span><i class="fa-solid fa-stethoscope"></i> <?= htmlspecialchars($qtdEventosConsulta) ?></span>
                        <h4>Consultas</h4>
                    </article>

                    <article class="card-evento-tipo vacinacao">
                        <span><i class="fa-solid fa-syringe"></i> <?= htmlspecialchars($qtdEventosVacinacao) ?></span>
                        <h4>Vacinações</h4>
                    </article>

                    <article class="card-evento-tipo manutencao">
                        <span><i class="fa-solid fa-screwdriver-wrench"></i> <?= htmlspecialchars($qtdEventosManutencao) ?></span>
                        <h4>Manutenções</h4>
                    </article>

                    <article class="card-evento-tipo transferencia">
                        <span><i class="fa-solid fa-arrow-right-arrow-left"></i> <?= htmlspecialchars($qtdEventosTransferencia) ?></span>
                        <h4>Transferências</h4>
                    </article>

                    <article class="card-evento-tipo outro">
                        <span><i class="fa-solid fa-calendar-check"></i> <?= htmlspecialchars($qtdEventosOutro) ?></span>
                        <h4>Outros</h4>
                    </article>
                </div>

                <div class="grafico-container grafico-tipos">
                    <canvas id="graficoEventosTipos"></canvas>
                </div>
            </section>
            </div>

            <section class="bloco-eventos bloco-meses">
                <h3>Eventos por Mês</h3>
                <div class="grafico-container grafico-meses">
                    <canvas id="graficoEventosMes"></canvas>
                </div>
            </section>
        </section>

        <!-- ============================================================
             SITUAÇÃO DA SAÚDE DOS ANIMAIS
        ============================================================= -->

        <section class="bloco-dashboard bloco-saude">
            <h2>Saúde dos Animais</h2>
            <div class="saude-conteudo">
                <article class="card-saude">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <h3>Animais Saudáveis</h3>
                    <p><?= htmlspecialchars($qtdAnimaisSaudaveis) ?></p>
                </article>
                <div class="grafico-container grafico-saude">
                    <canvas id="graficoAnimaisSaude"></canvas>
                </div>
            </div>
        </section>

        <!-- ============================================================
             ALERTAS IMPORTANTES
        ============================================================= -->

        <section class="bloco-dashboard bloco-alertas">
            <h2>Alertas Importantes</h2>

            <div class="alertas-grid">
                <?php if ($qtdEventosCancelados > 0): ?>
                    <article class="alerta-card alerta-atencao">
                        <i class="fa-solid fa-calendar-xmark"></i>
                        <div>
                            <h3>Eventos Cancelados</h3>
                            <p>Existem <?= htmlspecialchars($qtdEventosCancelados) ?> evento(s) cancelado(s).</p>
                            <a href="../eventos/index.php">Ver Eventos <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="alerta-card alerta-ok">
                        <i class="fa-solid fa-circle-check"></i>
                        <div><h3>Eventos Cancelados</h3><p>Nenhum evento cancelado.</p></div>
                    </article>
                <?php endif; ?>

                <?php if ($qtdEventosHoje > 0): ?>
                    <article class="alerta-card alerta-info">
                        <i class="fa-solid fa-calendar-day"></i>
                        <div>
                            <h3>Eventos Hoje</h3>
                            <p>Existem <?= htmlspecialchars($qtdEventosHoje) ?> evento(s) hoje.</p>
                            <a href="../eventos/index.php">Ver Eventos <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="alerta-card alerta-ok">
                        <i class="fa-solid fa-calendar-check"></i>
                        <div><h3>Eventos Hoje</h3><p>Não há nenhum evento hoje.</p></div>
                    </article>
                <?php endif; ?>

                <?php if ($qtdConsultasHoje > 0): ?>
                    <article class="alerta-card alerta-info">
                        <i class="fa-solid fa-stethoscope"></i>
                        <div>
                            <h3>Consultas Hoje</h3>
                            <p>Existem <?= htmlspecialchars($qtdConsultasHoje) ?> consulta(s) hoje.</p>
                            <a href="../consultas/index.php">Ver Consultas <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="alerta-card alerta-ok">
                        <i class="fa-solid fa-heart-pulse"></i>
                        <div><h3>Consultas Hoje</h3><p>Não há nenhuma consulta hoje.</p></div>
                    </article>
                <?php endif; ?>

                <?php if ($qtdSemEstoque > 0): ?>
                    <article class="alerta-card alerta-critico">
                        <i class="fa-solid fa-box-open"></i>
                        <div>
                            <h3>Sem Estoque</h3>
                            <p>Existem <?= htmlspecialchars($qtdSemEstoque) ?> medicamento(s) sem estoque.</p>
                            <a href="../medicamentos/index.php">Ver Medicamentos <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="alerta-card alerta-ok">
                        <i class="fa-solid fa-box"></i>
                        <div><h3>Sem Estoque</h3><p>Não há nenhum medicamento sem estoque.</p></div>
                    </article>
                <?php endif; ?>

                <?php if ($qtdEstoqueBaixo > 0): ?>
                    <article class="alerta-card alerta-atencao">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <div>
                            <h3>Estoque Baixo</h3>
                            <p>Existem <?= htmlspecialchars($qtdEstoqueBaixo) ?> medicamento(s) com estoque baixo.</p>
                            <a href="../medicamentos/index.php">Ver Medicamentos <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="alerta-card alerta-ok">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <div><h3>Estoque Baixo</h3><p>Não há nenhum medicamento com estoque baixo.</p></div>
                    </article>
                <?php endif; ?>
            </div>
        </section>


        <!-- ============================================================
            PÓXIMOS EVENTOS
        ============================================================= -->
        <section class="bloco-dashboard bloco-proximos">
            <h2>Próximos Eventos na Agenda</h2>

            <?php if (empty($proximosEventos)): ?>
                <p>Nenhum evento próximo encontrado.</p>
            <?php else: ?>
                <?php foreach ($proximosEventos as $evento): ?>
                    <!-- Tratamento de data e horário de eventos -->
                    <?php $dataEvento = date('d/m/Y \à\s H:i', strtotime($evento['data_inicio'])); ?>
                    <article class="card-proximo-evento">
                        <div class="proximo-evento-principal">
                            <span class="tipo-evento"><?= htmlspecialchars($evento['tipo']) ?></span>
                            <h3><?= htmlspecialchars($evento['titulo']) ?></h3>
                            <?php if (!empty($evento['animal_nome'])): ?>
                                <p><i class="fa-solid fa-paw"></i> <?= htmlspecialchars($evento['animal_nome']) ?></p>
                            <?php elseif (!empty($evento['habitat_nome'])): ?>
                                <p><i class="fa-solid fa-leaf"></i> <?= htmlspecialchars($evento['habitat_nome']) ?></p>
                            <?php endif; ?>
                        </div>
                        <p class="data-proximo-evento"><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($dataEvento) ?></p>
                        <span class="status-proximo-evento"><?= htmlspecialchars($evento['status']) ?></span>
                    </article>
                <?php endforeach; ?>
                <div>
                    <a href="../eventos/index.php">Ver Todos os Eventos</a>
                </div>
            <?php endif; ?>
        </section>


        <!-- ============================================================
             ACESSO RÁPIDO
        ============================================================= -->

        <section class="bloco-dashboard bloco-acesso">
            <h2>Acesso Rápido</h2>

            <div class="acessos-grid">
                <?php if (nivelMinimo(100)): ?>
                    <article class="acesso-card acesso-administracao">
                        <h3><i class="fa-solid fa-gear"></i> Administração</h3>
                        <a href="../funcionarios/index.php">Funcionários <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../instituicao/index.php">Configurações da Instituição <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </article>
                <?php endif; ?>

                <?php if (nivelMinimo(60)): ?>
                    <article class="acesso-card acesso-veterinaria">
                        <h3><i class="fa-solid fa-stethoscope"></i> Veterinária</h3>
                        <a href="../consultas/index.php">Consultas <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../vacinas/index.php">Vacinas <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../medicamentos/index.php">Medicamentos <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </article>
                <?php endif; ?>

                <?php if (nivelMinimo(40)): ?>
                    <article class="acesso-card acesso-manejo">
                        <h3><i class="fa-solid fa-leaf"></i> Manejo</h3>
                        <a href="../alimentacoes/index.php">Alimentação <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../habitats/index.php">Habitats <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../manutencoes/index.php">Manutenção de Habitats <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../especies/index.php">Espécies <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </article>
                <?php endif; ?>

                <?php if (nivelMinimo(20)): ?>
                    <article class="acesso-card acesso-operacoes">
                        <h3><i class="fa-solid fa-clipboard-list"></i> Operações</h3>
                        <a href="../animais/index.php">Animais <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="../eventos/index.php">Eventos <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include "../includes/dashboard-footer.php" ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ============================================================
        // GRÁFICOS DE EVENTOS
        // ============================================================

        // Gráfico de eventos por status
        const eventosStatus = <?= json_encode($eventosPorStatus) ?>;
        const graficoStatus = document.getElementById('graficoEventosStatus');

        const labelsStatus = eventosStatus.map(function(evento) {
            return evento.status;
        });

        const valoresStatus = eventosStatus.map(function(evento) {
            return evento.total;
        });

        const coresStatus = {
            'Agendado': '#4776E6',
            'Em andamento': '#E67E22',
            'Concluído': '#27AE60',
            'Cancelado': '#E84D8A'
        };

        new Chart(graficoStatus, {
            type: 'doughnut',
            data: {
                labels: labelsStatus,
                datasets: [{
                    data: valoresStatus,
                    backgroundColor: labelsStatus.map(status => coresStatus[status] || '#95A5A6'),
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });

        // Gráfico de eventos por tipo
        const eventosTipos = <?= json_encode($eventosPorTipo) ?>;
        const graficoTipos = document.getElementById('graficoEventosTipos');

        const labelsTipos = eventosTipos.map(function(evento) {
            return evento.tipo;
        });

        const valoresTipos = eventosTipos.map(function(evento) {
            return evento.total;
        });

        const coresTipos = {
            'Consulta': getComputedStyle(document.documentElement).getPropertyValue('--tipo-consulta').trim() || '#4776E6',
            'Vacinação': getComputedStyle(document.documentElement).getPropertyValue('--tipo-vacinacao').trim() || '#9B59D0',
            'Manutenção': getComputedStyle(document.documentElement).getPropertyValue('--tipo-manutencao').trim() || '#E67E22',
            'Transferência': getComputedStyle(document.documentElement).getPropertyValue('--tipo-transferencia').trim() || '#16A6A1',
            'Outro': getComputedStyle(document.documentElement).getPropertyValue('--tipo-outro').trim() || '#64748B'
        };

        new Chart(graficoTipos, {
            type: 'doughnut',
            data: {
                labels: labelsTipos,
                datasets: [{
                    data: valoresTipos,
                    backgroundColor: labelsTipos.map(function(tipo) { return coresTipos[tipo] || '#95A5A6'; }),
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });

        // Gráfico de eventos por mês
        const eventosMes = <?= json_encode($eventosPorMes) ?>;
        const graficoMes = document.getElementById('graficoEventosMes');

        const labelsMes = eventosMes.map(function(evento) {
            return evento.mes;
        });

        const valoresMes = eventosMes.map(function(evento) {
            return evento.total;
        });

        new Chart(graficoMes, {
            type: 'line',
            data: {
                labels: labelsMes,
                datasets: [{
                    label: 'Eventos',
                    data: valoresMes,
                    borderColor: '#2E7D32',
                    backgroundColor: 'rgba(46, 125, 50, 0.14)',
                    pointBackgroundColor: '#2E7D32',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        // ============================================================
        // GRÁFICOS DE ANIMAIS
        // ============================================================

        // Gráfico de saúde dos animais
        const animaisSaude = <?= json_encode($animaisPorSaude) ?>;
        const graficoSaude = document.getElementById('graficoAnimaisSaude');

        const labelsSaude = animaisSaude.map(function(animal) {
            return animal.nome;
        });

        const valoresSaude = animaisSaude.map(function(animal) {
            return animal.total;
        });

        new Chart(graficoSaude, {
            type: 'doughnut',
            data: {
                labels: labelsSaude,
                datasets: [{
                    data: valoresSaude,
                    backgroundColor: ['#27AE60', '#E67E22', '#E84D8A', '#4776E6', '#16A6A1'],
                    borderColor: '#FFFFFF',
                    borderWidth: 3
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
</body>

</html>