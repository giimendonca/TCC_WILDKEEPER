<?php

/**
 * Registra e efetiva uma transferência concluída.
 * Deve ser chamada dentro de uma transação já iniciada.
 */
function registrarHistoricoTransferencia(mysqli $conexao, array $evento, int $instituicaoId): void
{
    if (($evento['tipo'] ?? '') !== 'Transferência' || ($evento['status'] ?? '') !== 'Concluído') {
        return;
    }

    $animalId = (int) ($evento['animal_id'] ?? 0);
    $habitatNovoId = (int) ($evento['habitat_id'] ?? 0);
    $funcionarioId = (int) ($evento['funcionario_id'] ?? 0);
    $eventoId = (int) ($evento['id'] ?? 0);
    $motivo = trim($evento['descricao'] ?? '');
    $dataMudanca = date('Y-m-d', strtotime($evento['data_inicio'] ?? 'now'));

    if (!$animalId || !$habitatNovoId || !$funcionarioId || !$eventoId || $motivo === '') {
        throw new Exception('Para concluir uma transferência, informe animal, habitat de destino e motivo.');
    }

    $sqlAnimal = "SELECT habitat_id FROM animais WHERE id = ? AND instituicao_id = ? FOR UPDATE";
    $stmtAnimal = $conexao->prepare($sqlAnimal);
    $stmtAnimal->bind_param("ii", $animalId, $instituicaoId);
    $stmtAnimal->execute();
    $animal = $stmtAnimal->get_result()->fetch_assoc();

    if (!$animal) {
        throw new Exception('Animal não encontrado nesta instituição.');
    }

    $habitatAnteriorId = (int) $animal['habitat_id'];

    if ($habitatAnteriorId === $habitatNovoId) {
        throw new Exception('O animal já está cadastrado neste habitat. Escolha um destino diferente.');
    }

    $sqlHabitat = "SELECT id FROM habitats WHERE id = ? AND instituicao_id = ?";
    $stmtHabitat = $conexao->prepare($sqlHabitat);
    $stmtHabitat->bind_param("ii", $habitatNovoId, $instituicaoId);
    $stmtHabitat->execute();

    if (!$stmtHabitat->get_result()->fetch_assoc()) {
        throw new Exception('O habitat de destino não pertence a esta instituição.');
    }

    $sqlDuplicidade = "SELECT id FROM historico_habitats WHERE evento_id = ? AND instituicao_id = ?";
    $stmtDuplicidade = $conexao->prepare($sqlDuplicidade);
    $stmtDuplicidade->bind_param("ii", $eventoId, $instituicaoId);
    $stmtDuplicidade->execute();

    if ($stmtDuplicidade->get_result()->fetch_assoc()) {
        throw new Exception('Esta transferência já foi registrada no histórico.');
    }

    $sqlHistorico = "INSERT INTO historico_habitats
        (animal_id, habitat_anterior_id, habitat_novo_id, data_mudanca, motivo, funcionario_id, evento_id, instituicao_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtHistorico = $conexao->prepare($sqlHistorico);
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

    $sqlAtualizarAnimal = "UPDATE animais SET habitat_id = ? WHERE id = ? AND instituicao_id = ?";
    $stmtAtualizarAnimal = $conexao->prepare($sqlAtualizarAnimal);
    $stmtAtualizarAnimal->bind_param("iii", $habitatNovoId, $animalId, $instituicaoId);
    $stmtAtualizarAnimal->execute();

    if ($stmtAtualizarAnimal->affected_rows !== 1) {
        throw new Exception('Não foi possível atualizar o habitat do animal.');
    }
}
