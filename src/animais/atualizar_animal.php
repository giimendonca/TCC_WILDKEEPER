<?php

session_start();
require_once __DIR__ . '/../includes/csrf.php';
exigirTokenCsrfValido();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

requireNivel(40);

$animal = [
    "id" => trim($_POST['id'] ?? ''),
    "nome" => trim($_POST['nome'] ?? ''),
    "sexo" => trim($_POST['sexo'] ?? ''),
    "data_nascimento" => trim($_POST['data_nascimento'] ?? ''),
    "data_chegada" => trim($_POST['data_chegada'] ?? ''),
    "peso" => trim($_POST['peso'] ?? ''),
    "altura" => trim($_POST['altura'] ?? ''),
    "microchip" => trim($_POST['microchip'] ?? ''),
    "observacoes" => trim($_POST['observacoes'] ?? ''),
    "especie_id" => trim($_POST['especie_id'] ?? ''),
    "habitat_id" => trim($_POST['habitat_id'] ?? ''),
    "status_id" => trim($_POST['status_id'] ?? ''),
    "saude_status_id" => trim($_POST['saude_status_id'] ?? '')
];

$camposObrigatorios = [
    "id", "nome", "sexo", "data_nascimento", "data_chegada",
    "peso", "altura", "microchip", "observacoes", "especie_id",
    "habitat_id", "status_id", "saude_status_id"
];

if (!verificarCamposObrigatorios($animal, $camposObrigatorios)) {
    die("Há campos obrigatórios não preenchidos.");
}

try {
    // Confirma o animal e recupera o habitat atual dentro da instituição.
    $stmtAtual = $conexao->prepare("SELECT habitat_id FROM animais WHERE id = ? AND instituicao_id = ?");
    $stmtAtual->bind_param("ii", $animal['id'], $_SESSION['instituicao_id']);
    $stmtAtual->execute();
    $animalAtual = $stmtAtual->get_result()->fetch_assoc();

    if (!$animalAtual) {
        throw new Exception("Animal não encontrado.");
    }

    // Impede associar o animal a um habitat de outra instituição.
    $stmtHabitat = $conexao->prepare("SELECT id FROM habitats WHERE id = ? AND instituicao_id = ?");
    $stmtHabitat->bind_param("ii", $animal['habitat_id'], $_SESSION['instituicao_id']);
    $stmtHabitat->execute();

    if (!$stmtHabitat->get_result()->fetch_assoc()) {
        throw new Exception("Habitat inválido para esta instituição.");
    }

    $habitatAnteriorId = (int) $animalAtual['habitat_id'];
    $habitatNovoId = (int) $animal['habitat_id'];
    $mudouHabitat = $habitatAnteriorId !== $habitatNovoId;

    $conexao->begin_transaction();

    $sql = "UPDATE animais SET
                nome = ?,
                sexo = ?,
                data_nascimento = ?,
                data_chegada = ?,
                peso = ?,
                altura = ?,
                microchip = ?,
                observacoes = ?,
                especie_id = ?,
                habitat_id = ?,
                status_id = ?,
                saude_status_id = ?
            WHERE id = ? AND instituicao_id = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "ssssddssiiiiii",
        $animal['nome'],
        $animal['sexo'],
        $animal['data_nascimento'],
        $animal['data_chegada'],
        $animal['peso'],
        $animal['altura'],
        $animal['microchip'],
        $animal['observacoes'],
        $animal['especie_id'],
        $animal['habitat_id'],
        $animal['status_id'],
        $animal['saude_status_id'],
        $animal['id'],
        $_SESSION['instituicao_id']
    );
    $stmt->execute();

    // Toda troca feita diretamente no cadastro também gera um registro de transferência.
    if ($mudouHabitat) {
        $motivo = "Mudança de habitat registrada durante a edição do cadastro do animal.";
        $tituloEvento = "Transferência de habitat: " . $animal['nome'];
        $tipoEvento = "Transferência";
        $statusEvento = "Concluído";
        $dataInicio = date("Y-m-d H:i:s");
        $dataFim = date("Y-m-d H:i:s", strtotime("+1 minute"));
        $animalId = (int) $animal['id'];
        $funcionarioId = (int) $_SESSION['id'];
        $instituicaoId = (int) $_SESSION['instituicao_id'];

        $sqlEvento = "INSERT INTO eventos
            (titulo, descricao, tipo, data_inicio, data_fim, animal_id, habitat_id, funcionario_id, status, instituicao_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtEvento = $conexao->prepare($sqlEvento);
        $stmtEvento->bind_param(
            "sssssiiisi",
            $tituloEvento,
            $motivo,
            $tipoEvento,
            $dataInicio,
            $dataFim,
            $animalId,
            $habitatNovoId,
            $funcionarioId,
            $statusEvento,
            $instituicaoId
        );
        $stmtEvento->execute();
        $eventoId = $conexao->insert_id;

        $sqlHistorico = "INSERT INTO historico_habitats
            (animal_id, habitat_anterior_id, habitat_novo_id, data_mudanca, motivo, funcionario_id, evento_id, instituicao_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtHistorico = $conexao->prepare($sqlHistorico);
        $dataMudanca = date("Y-m-d");
        $stmtHistorico->bind_param(
            "iiissiii",
            $animalId,
            $habitatAnteriorId,
            $habitatNovoId,
            $dataMudanca,
            $motivo,
            $funcionarioId,
            $eventoId,
            $instituicaoId
        );
        $stmtHistorico->execute();
    }

    $conexao->commit();
} catch (Throwable $e) {
    $conexao->rollback();
    die("Erro ao atualizar animal: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
}

header("Location: mostrar_animal.php?id=" . urlencode($animal['id']));
exit();

?>