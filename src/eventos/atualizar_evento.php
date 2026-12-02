<?php

session_start();
require_once __DIR__ . '/../includes/csrf.php';
exigirTokenCsrfValido();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";
require_once "../includes/historico_habitats.php";

// ====================================
// Verificações de sessão
// ====================================

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão
requireNivel(40);

// ====================================
// Dados do evento
// ====================================

$evento = [
    "id" => trim($_POST['id'] ?? ''),
    "titulo" => trim($_POST['titulo'] ?? ''),
    "descricao" => trim($_POST['descricao'] ?? ''),
    "tipo" => trim($_POST['tipo'] ?? ''),
    "data_inicio" => trim($_POST['data_inicio'] ?? ''),
    "data_fim" => trim($_POST['data_fim'] ?? ''),
    "animal_id" => trim($_POST['animal_id'] ?? ''),
    "habitat_id" => trim($_POST['habitat_id'] ?? ''),
    "funcionario_id" => trim($_POST['funcionario_id'] ?? ''),
    "status" => trim($_POST['status'] ?? ''),
    "instituicao_id" => $_SESSION['instituicao_id']
];

// ====================================
// Campos obrigatórios
// ====================================

$camposObrigatorios = [
    "id",
    "titulo",
    "tipo",
    "data_inicio",
    "data_fim",
    "funcionario_id",
    "status",
    "instituicao_id"
];

// Verifica se os campos obrigatórios foram preenchidos
if (!verificarCamposObrigatorios($evento, $camposObrigatorios)) {
    die("Há campos obrigatórios não preenchidos.");
}

// ====================================
// Validação do tipo
// ====================================

$tiposPermitidos = [
    "Consulta",
    "Vacinação",
    "Manutenção",
    "Transferência",
    "Outro"
];

if (!in_array($evento['tipo'], $tiposPermitidos)) {
    die("Tipo de evento inválido.");
}

// ====================================
// Regras de associação conforme o tipo
// ====================================

$regrasAssociacao = [
    "Consulta" => ["animal" => true, "habitat" => false],
    "Vacinação" => ["animal" => true, "habitat" => false],
    "Manutenção" => ["animal" => false, "habitat" => true],
    "Transferência" => ["animal" => true, "habitat" => true],
    "Outro" => ["animal" => false, "habitat" => false]
];

$regra = $regrasAssociacao[$evento['tipo']];

if ($evento['animal_id'] === "" && $regra['animal']) {
    die("Este tipo de evento exige a seleção de um animal.");
}

if ($evento['habitat_id'] === "" && $regra['habitat']) {
    die("Este tipo de evento exige a seleção de um habitat.");
}

// Campos que não se aplicam ao tipo selecionado são armazenados como NULL.
if (!$regra['animal'] && in_array($evento['tipo'], ["Consulta", "Vacinação", "Manutenção"], true)) {
    $evento['animal_id'] = null;
}

if (!$regra['habitat'] && in_array($evento['tipo'], ["Consulta", "Vacinação"], true)) {
    $evento['habitat_id'] = null;
}

if ($evento['animal_id'] === "") {
    $evento['animal_id'] = null;
}

if ($evento['habitat_id'] === "") {
    $evento['habitat_id'] = null;
}

// ====================================
// Validação do status
// ====================================

$statusPermitidos = [
    "Agendado",
    "Em andamento",
    "Concluído",
    "Cancelado"
];

if (!in_array($evento['status'], $statusPermitidos)) {
    die("Status de evento inválido.");
}

// ====================================
// Ajusta as datas
// ====================================

$evento['data_inicio'] = str_replace("T", " ", $evento['data_inicio']);
$evento['data_fim'] = str_replace("T", " ", $evento['data_fim']);

// Verifica se a data final é posterior à inicial
if (strtotime($evento['data_fim']) <= strtotime($evento['data_inicio'])) {
    die("A data de fim deve ser posterior à data de início.");
}

// ====================================
// Verifica se o evento pertence à instituição
// ====================================

$sqlEvento = "SELECT id, tipo, status
FROM eventos
WHERE id = ?
AND instituicao_id = ?";

$stmtEvento = $conexao->prepare($sqlEvento);
$stmtEvento->bind_param(
    "ii",
    $evento['id'],
    $evento['instituicao_id']
);
$stmtEvento->execute();

$resultEvento = $stmtEvento->get_result();

$eventoExistente = $resultEvento->fetch_assoc();

if (!$eventoExistente) {
    die("Evento não encontrado.");
}

if ($eventoExistente['tipo'] === 'Transferência' && $eventoExistente['status'] === 'Concluído') {
    die("Uma transferência concluída não pode ser editada para preservar o histórico registrado.");
}

// ====================================
// Verifica o funcionário
// ====================================

$sqlFuncionario = "SELECT id
FROM users
WHERE id = ?
AND instituicao_id = ?
AND status != 'Desligado'";

$stmtFuncionario = $conexao->prepare($sqlFuncionario);
$stmtFuncionario->bind_param(
    "ii",
    $evento['funcionario_id'],
    $evento['instituicao_id']
);
$stmtFuncionario->execute();

$resultFuncionario = $stmtFuncionario->get_result();

if ($resultFuncionario->num_rows == 0) {
    die("Funcionário inválido.");
}

// ====================================
// Verifica o animal
// ====================================

if ($evento['animal_id'] != "") {

    $sqlAnimal = "SELECT id
    FROM animais
    WHERE id = ?
    AND instituicao_id = ?";

    $stmtAnimal = $conexao->prepare($sqlAnimal);
    $stmtAnimal->bind_param(
        "ii",
        $evento['animal_id'],
        $evento['instituicao_id']
    );
    $stmtAnimal->execute();

    $resultAnimal = $stmtAnimal->get_result();

    if ($resultAnimal->num_rows == 0) {
        die("Animal inválido.");
    }

} else {

    $evento['animal_id'] = null;

}

// ====================================
// Verifica o habitat
// ====================================

if ($evento['habitat_id'] != "") {

    $sqlHabitat = "SELECT id
    FROM habitats
    WHERE id = ?
    AND instituicao_id = ?";

    $stmtHabitat = $conexao->prepare($sqlHabitat);
    $stmtHabitat->bind_param(
        "ii",
        $evento['habitat_id'],
        $evento['instituicao_id']
    );
    $stmtHabitat->execute();

    $resultHabitat = $stmtHabitat->get_result();

    if ($resultHabitat->num_rows == 0) {
        die("Habitat inválido.");
    }

} else {

    $evento['habitat_id'] = null;

}

// ====================================
// Atualiza o evento e registra a transferência, se concluída
// ====================================

try {
    $conexao->begin_transaction();

$sql = "UPDATE eventos
SET
    titulo = ?,
    descricao = ?,
    tipo = ?,
    data_inicio = ?,
    data_fim = ?,
    animal_id = ?,
    habitat_id = ?,
    funcionario_id = ?,
    status = ?
WHERE id = ?
AND instituicao_id = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "sssssiiisii",
    $evento['titulo'],
    $evento['descricao'],
    $evento['tipo'],
    $evento['data_inicio'],
    $evento['data_fim'],
    $evento['animal_id'],
    $evento['habitat_id'],
    $evento['funcionario_id'],
    $evento['status'],
    $evento['id'],
    $evento['instituicao_id']
);

$stmt->execute();

$evento['id'] = (int) $evento['id'];
registrarHistoricoTransferencia($conexao, $evento, (int) $_SESSION['instituicao_id']);

$conexao->commit();

} catch (Throwable $e) {
    try { $conexao->rollback(); } catch (Throwable $erroRollback) {}
    if ($e instanceof mysqli_sql_exception) {
        error_log($e->getMessage());
        die("Não foi possível concluir a operação. Tente novamente.");
    }

    die(htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
}

header("Location: mostrar_evento.php?id=" . $evento['id']);
exit();