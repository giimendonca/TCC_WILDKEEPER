<?php
include_once "../includes/funcoes.php";
include_once "../includes/conexao.php";
session_start();

include_once "../includes/autenticacao.php";

if (!isset($_SESSION['id']) || empty($_SESSION['instituicao_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$idInstituicao = (int) $_SESSION['instituicao_id'];

/*
 * Relatório em PDF gerado no próprio PHP, sem dependência de biblioteca externa.
 * Os dados são consultados novamente no banco e sempre filtrados pela instituição
 * autenticada, seguindo a mesma lógica utilizada no dashboard.
 */

$qtdAnimais = countTabela($conexao, "animais", $idInstituicao);
$qtdHabitats = countTabela($conexao, "habitats", $idInstituicao);
$qtdEventos = countTabela($conexao, "eventos", $idInstituicao);
$qtdFuncionarios = countTabela($conexao, "users", $idInstituicao);
$qtdMedicamentos = countTabela($conexao, "medicamentos", $idInstituicao);
$qtdEspecies = countTabelaGlobal($conexao, "especies");
$qtdConsultas = countEventos($conexao, "tipo", "Consulta", $idInstituicao);

$qtdEventosAgendados = countEventos($conexao, "status", "Agendado", $idInstituicao);
$qtdEventosAndamento = countEventos($conexao, "status", "Em andamento", $idInstituicao);
$qtdEventosConcluidos = countEventos($conexao, "status", "Concluído", $idInstituicao);
$qtdEventosCancelados = countEventos($conexao, "status", "Cancelado", $idInstituicao);

$qtdEventosConsulta = countEventos($conexao, "tipo", "Consulta", $idInstituicao);
$qtdEventosVacinacao = countEventos($conexao, "tipo", "Vacinação", $idInstituicao);
$qtdEventosManutencao = countEventos($conexao, "tipo", "Manutenção", $idInstituicao);
$qtdEventosTransferencia = countEventos($conexao, "tipo", "Transferência", $idInstituicao);
$qtdEventosOutro = countEventos($conexao, "tipo", "Outro", $idInstituicao);

$qtdEstoqueBaixo = countMedicamentosEstoque($conexao, 5, $idInstituicao);
$qtdSemEstoque = countMedicamentosSemEstoque($conexao, $idInstituicao);
$medicamentosEstoqueBaixo = listarMedicamentosEstoqueBaixo($conexao, 5, $idInstituicao);

$qtdAnimaisSaudaveis = countAnimaisSaudaveis($conexao, $idInstituicao);
$animaisPorSaude = countAnimaisPorSaude($conexao, $idInstituicao);
$eventosPorMes = countEventosPorMes($conexao, $idInstituicao);
$proximosEventos = listarProximosEventos($conexao, $idInstituicao);

function adicionarLinhaRelatorio(&$linhas, $texto = "")
{
    $texto = trim((string) $texto);
    if ($texto === "") {
        $linhas[] = "";
        return;
    }

    $texto = str_replace(["\r", "\n", "\t"], " ", $texto);
    $partes = wordwrap($texto, 88, "\n", true);
    foreach (explode("\n", $partes) as $parte) {
        $linhas[] = $parte;
    }
}

$linhas = [];
adicionarLinhaRelatorio($linhas, "INFORMACOES GERAIS");
adicionarLinhaRelatorio($linhas, "Instituicao: " . ($_SESSION['instituicao_nome'] ?? 'Instituicao'));
adicionarLinhaRelatorio($linhas, "Responsavel pela emissao: " . ($_SESSION['nome'] ?? 'Usuario'));
adicionarLinhaRelatorio($linhas, "Data de emissao: " . date("d/m/Y H:i"));
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "1. RESUMO");
adicionarLinhaRelatorio($linhas, "Animais: " . $qtdAnimais . " | Especies: " . $qtdEspecies . " | Habitats: " . $qtdHabitats);
adicionarLinhaRelatorio($linhas, "Funcionarios: " . $qtdFuncionarios . " | Consultas: " . $qtdConsultas);
adicionarLinhaRelatorio($linhas, "Eventos: " . $qtdEventos . " | Medicamentos cadastrados: " . $qtdMedicamentos);
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "2. SITUACAO DOS EVENTOS");
adicionarLinhaRelatorio($linhas, "Por status:");
adicionarLinhaRelatorio($linhas, "Agendados: " . $qtdEventosAgendados . " | Em andamento: " . $qtdEventosAndamento);
adicionarLinhaRelatorio($linhas, "Concluidos: " . $qtdEventosConcluidos . " | Cancelados: " . $qtdEventosCancelados);
adicionarLinhaRelatorio($linhas, "Por tipo:");
adicionarLinhaRelatorio($linhas, "Consultas: " . $qtdEventosConsulta . " | Vacinacoes: " . $qtdEventosVacinacao);
adicionarLinhaRelatorio($linhas, "Manutencoes: " . $qtdEventosManutencao . " | Transferencias: " . $qtdEventosTransferencia);
adicionarLinhaRelatorio($linhas, "Outros: " . $qtdEventosOutro);
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "3. EVENTOS POR MES");
if (empty($eventosPorMes)) {
    adicionarLinhaRelatorio($linhas, "Nenhum evento cadastrado.");
} else {
    foreach ($eventosPorMes as $mes) {
        $partesMes = explode("-", $mes['mes']);
        $nomesMeses = [1 => "Janeiro", 2 => "Fevereiro", 3 => "Marco", 4 => "Abril", 5 => "Maio", 6 => "Junho", 7 => "Julho", 8 => "Agosto", 9 => "Setembro", 10 => "Outubro", 11 => "Novembro", 12 => "Dezembro"];
        $numeroMes = isset($partesMes[1]) ? (int) $partesMes[1] : 0;
        $nomeMes = isset($nomesMeses[$numeroMes]) ? $nomesMeses[$numeroMes] . "/" . $partesMes[0] : $mes['mes'];
        adicionarLinhaRelatorio($linhas, $nomeMes . ": " . $mes['total'] . " evento(s)");
    }
}
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "4. SAUDE DOS ANIMAIS");
adicionarLinhaRelatorio($linhas, "Animais saudaveis: " . $qtdAnimaisSaudaveis);
if (empty($animaisPorSaude)) {
    adicionarLinhaRelatorio($linhas, "Nenhuma informacao de saude encontrada.");
} else {
    foreach ($animaisPorSaude as $situacao) {
        adicionarLinhaRelatorio($linhas, $situacao['nome'] . ": " . $situacao['total']);
    }
}
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "5. ALERTAS IMPORTANTES");
adicionarLinhaRelatorio($linhas, "Eventos cancelados: " . $qtdEventosCancelados);
$dataHoje = date("Y-m-d 00:00:00");
$dataAmanha = date("Y-m-d 00:00:00", strtotime("+1 day"));
$qtdEventosHoje = countEventosPeriodo($conexao, $dataHoje, $dataAmanha, $idInstituicao);
$qtdConsultasHoje = countEventosTipoPeriodo($conexao, "tipo", "Consulta", $dataHoje, $dataAmanha, $idInstituicao);
adicionarLinhaRelatorio($linhas, "Eventos hoje: " . $qtdEventosHoje . " | Consultas hoje: " . $qtdConsultasHoje);
adicionarLinhaRelatorio($linhas, "Medicamentos sem estoque: " . $qtdSemEstoque);
adicionarLinhaRelatorio($linhas, "Medicamentos com estoque baixo (ate 5): " . $qtdEstoqueBaixo);
if (!empty($medicamentosEstoqueBaixo)) {
    adicionarLinhaRelatorio($linhas, "Medicamentos que precisam de atencao:");
    foreach ($medicamentosEstoqueBaixo as $medicamento) {
        adicionarLinhaRelatorio($linhas, "- " . $medicamento['nome'] . " | Estoque: " . $medicamento['estoque'] . " | Lote: " . ($medicamento['lote'] ?: "Nao informado"));
    }
}
adicionarLinhaRelatorio($linhas);
adicionarLinhaRelatorio($linhas, "6. PROXIMOS EVENTOS");
if (empty($proximosEventos)) {
    adicionarLinhaRelatorio($linhas, "Nenhum evento futuro encontrado.");
} else {
    foreach ($proximosEventos as $evento) {
        $dataEvento = date("d/m/Y H:i", strtotime($evento['data_inicio']));
        adicionarLinhaRelatorio($linhas, $evento['tipo'] . " - " . $evento['titulo']);
        adicionarLinhaRelatorio($linhas, $dataEvento . " | Status: " . $evento['status']);
        if (!empty($evento['animal_nome'])) {
            adicionarLinhaRelatorio($linhas, "Animal: " . $evento['animal_nome']);
        } elseif (!empty($evento['habitat_nome'])) {
            adicionarLinhaRelatorio($linhas, "Habitat: " . $evento['habitat_nome']);
        }
    }
}

/* Montagem de um PDF simples com fonte Helvetica, sem instalar bibliotecas. */
$paginas = array_chunk($linhas, 43);
if (empty($paginas)) {
    $paginas = [[]];
}

$objetos = [];
$objetos[1] = "<< /Type /Catalog /Pages 2 0 R >>";
$objetos[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
$idsPaginas = [];
$proximoObjeto = 4;

foreach ($paginas as $indice => $conteudoPagina) {
    $idPagina = $proximoObjeto++;
    $idConteudo = $proximoObjeto++;
    $idsPaginas[] = $idPagina;

    $comandos = "BT\n/F1 15 Tf\n48 795 Td\n(WildKeeper | Relatorio do Dashboard) Tj\n/F1 9 Tf\n0 -18 Td\n(Pagina " . ($indice + 1) . " de " . count($paginas) . ") Tj\n";
    $comandos .= "0 -22 Td\n";
    foreach ($conteudoPagina as $linha) {
        $texto = function_exists("iconv") ? iconv("UTF-8", "Windows-1252//TRANSLIT//IGNORE", $linha) : $linha;
        if ($texto === false) {
            $texto = preg_replace('/[^\x20-\x7E]/', '', $linha);
        }
        $texto = str_replace(["\\", "(", ")"], ["\\\\", "\\(", "\\)"], $texto);
        $comandos .= "(" . $texto . ") Tj\n0 -15 Td\n";
    }
    $comandos .= "ET";

    $objetos[$idPagina] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents " . $idConteudo . " 0 R >>";
    $objetos[$idConteudo] = "<< /Length " . strlen($comandos) . " >>\nstream\n" . $comandos . "\nendstream";
}

$referenciasPaginas = implode(" ", array_map(function ($id) {
    return $id . " 0 R";
}, $idsPaginas));
$objetos[2] = "<< /Type /Pages /Kids [" . $referenciasPaginas . "] /Count " . count($idsPaginas) . " >>";
ksort($objetos);

$pdf = "%PDF-1.4\n";
$offsets = [0];
foreach ($objetos as $id => $objeto) {
    $offsets[$id] = strlen($pdf);
    $pdf .= $id . " 0 obj\n" . $objeto . "\nendobj\n";
}
$inicioXref = strlen($pdf);
$totalObjetos = max(array_keys($objetos)) + 1;
$pdf .= "xref\n0 " . $totalObjetos . "\n0000000000 65535 f \n";
for ($i = 1; $i < $totalObjetos; $i++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
}
$pdf .= "trailer\n<< /Size " . $totalObjetos . " /Root 1 0 R >>\nstartxref\n" . $inicioXref . "\n%%EOF";

$nomeArquivo = "relatorio-wildkeeper-" . date("Y-m-d") . ".pdf";
header("Content-Type: application/pdf");
header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');
header("Content-Length: " . strlen($pdf));
header("Cache-Control: private, no-store, no-cache, must-revalidate");
echo $pdf;
exit();
