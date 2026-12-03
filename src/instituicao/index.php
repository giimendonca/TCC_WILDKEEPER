<?php
include "../includes/funcoes.php";
include "../includes/conexao.php";
session_start();

include "../includes/autenticacao.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

requireNivel(100);

$sql = "SELECT * FROM instituicoes WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('i', $_SESSION['instituicao_id']);
$stmt->execute();
$result = $stmt->get_result();
$instituicao = $result->fetch_assoc();

$qtdFuncionarios = countTabela($conexao, 'users', $_SESSION['instituicao_id']);
$qtdFuncionariosStatus = countFuncionariosPorColuna($conexao, 'status', $_SESSION['instituicao_id']);
$qtdFuncionariosCargo = countFuncionariosPorCargo($conexao, $_SESSION['instituicao_id']);

$qtdAnimais = countTabela($conexao, "animais", $_SESSION['instituicao_id']);
$qtdHabitats = countTabela($conexao, "habitats", $_SESSION['instituicao_id']);
$qtdEventos = countTabela($conexao, "eventos", $_SESSION['instituicao_id']);
$qtdMedicamentos = countTabela($conexao, "medicamentos", $_SESSION['instituicao_id']);
$qtdConsultas = countEventos($conexao, 'tipo', 'Consulta', $_SESSION['instituicao_id']);

$ultimoFuncionario = ultimoInsert($conexao, 'nome', 'users', $_SESSION['instituicao_id']);
$ultimoEvento = ultimoInsert($conexao, 'titulo', 'eventos', $_SESSION['instituicao_id']);
$ultimoAnimal = ultimoInsert($conexao, 'nome', 'animais', $_SESSION['instituicao_id']);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Instituição | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/instituicao/instituicao.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>

    <main class="pagina-instituicao">
        <section class="instituicao-hero">
            <div class="instituicao-hero-conteudo">
                <span class="instituicao-eyebrow"><i class="fa-solid fa-building-shield"></i> ÁREA ADMINISTRATIVA</span>
                <h1><?= htmlspecialchars($_SESSION['instituicao_nome']) ?></h1>
                <p>Gerencie as informações e acompanhe os dados da sua instituição em um só lugar.</p>
            </div>
            <a class="botao-editar-instituicao" href="editar_instituicao.php?id=<?= (int) $_SESSION['instituicao_id'] ?>">
                <i class="fa-solid fa-pen-to-square"></i> Editar informações
            </a>
            <span class="instituicao-hero-decoracao" aria-hidden="true"><i class="fa-solid fa-leaf"></i></span>
        </section>

        <section class="secao-instituicao secao-dados">
            <div class="titulo-secao-instituicao">
                <div>
                    <span class="instituicao-eyebrow">IDENTIFICAÇÃO E CONTATO</span>
                    <h2>Dados principais</h2>
                    <p>Informações cadastrais e canais de contato da instituição.</p>
                </div>
                <span class="icone-titulo-secao"><i class="fa-solid fa-address-card"></i></span>
            </div>

            <div class="dados-instituicao-grid">
                <article class="dado-instituicao">
                    <span class="dado-icone"><i class="fa-solid fa-fingerprint"></i></span>
                    <div>
                        <h3>CNPJ</h3>
                        <p><?= htmlspecialchars($instituicao['cnpj'] ?? 'Não informado') ?></p>
                    </div>
                </article>
                <article class="dado-instituicao">
                    <span class="dado-icone"><i class="fa-solid fa-envelope"></i></span>
                    <div>
                        <h3>E-mail</h3>
                        <p><?= htmlspecialchars($instituicao['email'] ?? 'Não informado') ?></p>
                    </div>
                </article>
                <article class="dado-instituicao">
                    <span class="dado-icone"><i class="fa-solid fa-phone"></i></span>
                    <div>
                        <h3>Telefone</h3>
                        <p><?= htmlspecialchars($instituicao['telefone'] ?? 'Não informado') ?></p>
                    </div>
                </article>
                <article class="dado-instituicao">
                    <span class="dado-icone"><i class="fa-solid fa-globe"></i></span>
                    <div>
                        <h3>Website</h3>
                        <?php if (!empty($instituicao['website'])): ?>
                            <a href="<?= htmlspecialchars($instituicao['website'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($instituicao['website']) ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <?php else: ?>
                            <p class="dado-nao-informado">Não informado</p>
                        <?php endif; ?>
                    </div>
                </article>
                <article class="dado-instituicao dado-endereco">
                    <span class="dado-icone"><i class="fa-solid fa-location-dot"></i></span>
                    <div>
                        <h3>Endereço</h3>
                        <p><?= htmlspecialchars(trim(($instituicao['rua'] ?? '') . ', ' . ($instituicao['numero'] ?? '') . ' - ' . ($instituicao['bairro'] ?? '') . ', ' . ($instituicao['cidade'] ?? '') . ' - ' . ($instituicao['estado'] ?? '') . ', CEP ' . ($instituicao['cep'] ?? ''), " ,.-")) ?: 'Não informado' ?></p>
                    </div>
                </article>
            </div>
        </section>

        <section class="secao-instituicao secao-equipe">
            <div class="titulo-secao-instituicao">
                <div>
                    <span class="instituicao-eyebrow">GESTÃO DE PESSOAS</span>
                    <h2>Equipe da instituição</h2>
                    <p>Acompanhe a composição e a distribuição dos funcionários.</p>
                </div>
                <span class="icone-titulo-secao"><i class="fa-solid fa-users"></i></span>
            </div>

            <div class="equipe-total">
                <span class="equipe-total-icone"><i class="fa-solid fa-user-group"></i></span>
                <div><span>Total de funcionários</span><strong><?= number_format((int) $qtdFuncionarios, 0, ',', '.') ?></strong><small>Pessoas cadastradas na instituição</small></div>
            </div>

            <div class="equipe-status-grid">
                <?php if (!empty($qtdFuncionariosStatus)): ?>
                    <?php foreach ($qtdFuncionariosStatus as $qtd): ?>
                        <article class="equipe-status-card">
                            <span><?= htmlspecialchars($qtd['status']) ?></span>
                            <strong><?= number_format((int) $qtd['total'], 0, ',', '.') ?></strong>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="estado-vazio estado-vazio-compacto"><i class="fa-solid fa-users"></i> Ainda não há funcionários cadastrados.</p>
                <?php endif; ?>
            </div>

            <div class="graficos-equipe-grid">
                <article class="grafico-instituicao-card">
                    <div class="grafico-card-cabecalho">
                        <div>
                            <h3>Funcionários por status</h3>
                            <p>Distribuição conforme a situação cadastral.</p>
                        </div><i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <?php if (!empty($qtdFuncionariosStatus)): ?>
                        <div class="grafico-instituicao-area"><canvas id="graficoFuncionariosStatus" aria-label="Gráfico de funcionários por status" role="img"></canvas></div>
                    <?php else: ?>
                        <div class="grafico-vazio">Sem dados para exibir.</div>
                    <?php endif; ?>
                </article>
                <article class="grafico-instituicao-card">
                    <div class="grafico-card-cabecalho">
                        <div>
                            <h3>Funcionários por cargo</h3>
                            <p>Distribuição dos cargos na instituição.</p>
                        </div><i class="fa-solid fa-chart-column"></i>
                    </div>
                    <?php if (!empty($qtdFuncionariosCargo)): ?>
                        <div class="grafico-instituicao-area"><canvas id="graficoFuncionariosCargos" aria-label="Gráfico de funcionários por cargo" role="img"></canvas></div>
                    <?php else: ?>
                        <div class="grafico-vazio">Sem dados para exibir.</div>
                    <?php endif; ?>
                </article>
            </div>
        </section>

        <section class="secao-instituicao secao-resumo">
            <div class="titulo-secao-instituicao">
                <div>
                    <span class="instituicao-eyebrow">VISÃO GERAL</span>
                    <h2>Resumo da instituição</h2>
                    <p>Panorama dos principais registros do WildKeeper.</p>
                </div>
                <span class="icone-titulo-secao"><i class="fa-solid fa-chart-simple"></i></span>
            </div>

            <div class="resumo-instituicao-grid">
                <article class="resumo-instituicao-card resumo-animais"><span class="resumo-icone"><i class="fa-solid fa-paw"></i></span>
                    <div><strong><?= number_format((int) $qtdAnimais, 0, ',', '.') ?></strong>
                        <h3>Animais</h3>
                        <p>Registros cadastrados</p>
                    </div>
                </article>
                <article class="resumo-instituicao-card resumo-habitats"><span class="resumo-icone"><i class="fa-solid fa-tree"></i></span>
                    <div><strong><?= number_format((int) $qtdHabitats, 0, ',', '.') ?></strong>
                        <h3>Habitats</h3>
                        <p>Ambientes registrados</p>
                    </div>
                </article>
                <article class="resumo-instituicao-card resumo-consultas"><span class="resumo-icone"><i class="fa-solid fa-stethoscope"></i></span>
                    <div><strong><?= number_format((int) $qtdConsultas, 0, ',', '.') ?></strong>
                        <h3>Consultas</h3>
                        <p>Consultas registradas</p>
                    </div>
                </article>
                <article class="resumo-instituicao-card resumo-eventos"><span class="resumo-icone"><i class="fa-solid fa-calendar-days"></i></span>
                    <div><strong><?= number_format((int) $qtdEventos, 0, ',', '.') ?></strong>
                        <h3>Eventos</h3>
                        <p>Eventos cadastrados</p>
                    </div>
                </article>
                <article class="resumo-instituicao-card resumo-medicamentos"><span class="resumo-icone"><i class="fa-solid fa-capsules"></i></span>
                    <div><strong><?= number_format((int) $qtdMedicamentos, 0, ',', '.') ?></strong>
                        <h3>Medicamentos</h3>
                        <p>Itens cadastrados</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="secao-instituicao secao-registros">
            <div class="titulo-secao-instituicao">
                <div>
                    <span class="instituicao-eyebrow">ATIVIDADE RECENTE</span>
                    <h2>Últimos registros</h2>
                    <p>Os cadastros mais recentes realizados na instituição.</p>
                </div>
                <span class="icone-titulo-secao"><i class="fa-solid fa-clock-rotate-left"></i></span>
            </div>

            <div class="linha-do-tempo-registros">
                <?php if (!empty($ultimoFuncionario)): ?>
                    <article class="registro-recente"><span class="registro-icone registro-funcionario"><i class="fa-solid fa-user-plus"></i></span>
                        <div><span class="registro-categoria">FUNCIONÁRIO</span>
                            <h3><?= htmlspecialchars($ultimoFuncionario['nome']) ?></h3>
                            <p>Funcionário cadastrado mais recentemente</p>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="registro-recente"><span class="registro-icone registro-funcionario"><i class="fa-solid fa-user-plus"></i></span>
                        <div><span class="registro-categoria">FUNCIONÁRIO</span>
                            <h3>Nenhum registro</h3>
                            <p>Ainda não há funcionários cadastrados.</p>
                        </div>
                    </article>
                <?php endif; ?>

                <?php if (!empty($ultimoEvento)): ?>
                    <article class="registro-recente"><span class="registro-icone registro-evento"><i class="fa-solid fa-calendar-check"></i></span>
                        <div><span class="registro-categoria">EVENTO</span>
                            <h3><?= htmlspecialchars($ultimoEvento['titulo']) ?></h3>
                            <p>Evento cadastrado mais recentemente</p>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="registro-recente"><span class="registro-icone registro-evento"><i class="fa-solid fa-calendar-check"></i></span>
                        <div><span class="registro-categoria">EVENTO</span>
                            <h3>Nenhum registro</h3>
                            <p>Ainda não há eventos cadastrados.</p>
                        </div>
                    </article>
                <?php endif; ?>

                <?php if (!empty($ultimoAnimal)): ?>
                    <article class="registro-recente"><span class="registro-icone registro-animal"><i class="fa-solid fa-paw"></i></span>
                        <div><span class="registro-categoria">ANIMAL</span>
                            <h3><?= htmlspecialchars($ultimoAnimal['nome']) ?></h3>
                            <p>Animal cadastrado mais recentemente</p>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="registro-recente"><span class="registro-icone registro-animal"><i class="fa-solid fa-paw"></i></span>
                        <div><span class="registro-categoria">ANIMAL</span>
                            <h3>Nenhum registro</h3>
                            <p>Ainda não há animais cadastrados.</p>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include "../includes/dashboard-footer.php" ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const coresGraficos = ['#2E7D32', '#81C784', '#1565C0', '#E6A23C', '#7E57C2', '#26A69A', '#78909C'];
        const opcoesRosca = {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18,
                        color: '#52615A',
                        font: {
                            family: 'Poppins',
                            size: 11
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#263238',
                    padding: 12,
                    titleFont: {
                        family: 'Poppins'
                    },
                    bodyFont: {
                        family: 'Poppins'
                    }
                }
            }
        };

        const dadosStatus = <?= json_encode($qtdFuncionariosStatus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const canvasStatus = document.getElementById('graficoFuncionariosStatus');
        if (canvasStatus && dadosStatus.length) {
            new Chart(canvasStatus, {
                type: 'doughnut',
                data: {
                    labels: dadosStatus.map(item => item.status),
                    datasets: [{
                        data: dadosStatus.map(item => Number(item.total)),
                        backgroundColor: coresGraficos,
                        borderColor: '#FFFFFF',
                        borderWidth: 4,
                        hoverOffset: 7
                    }]
                },
                options: opcoesRosca
            });
        }

        const dadosCargos = <?= json_encode($qtdFuncionariosCargo, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const canvasCargos = document.getElementById('graficoFuncionariosCargos');
        if (canvasCargos && dadosCargos.length) {
            new Chart(canvasCargos, {
                type: 'doughnut',
                data: {
                    labels: dadosCargos.map(item => item.nome),
                    datasets: [{
                        data: dadosCargos.map(item => Number(item.total)),
                        backgroundColor: coresGraficos,
                        borderColor: '#FFFFFF',
                        borderWidth: 4,
                        hoverOffset: 7
                    }]
                },
                options: opcoesRosca
            });
        }
    </script>
</body>

</html>