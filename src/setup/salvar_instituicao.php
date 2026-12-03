<?php
require_once __DIR__ . '/../includes/csrf.php';
exigirTokenCsrfValido();
include "../includes/conexao.php";
include "../includes/funcoes.php";

function falharCadastro($mensagem)
{
    $_SESSION['feedback_cadastro'] = ['tipo' => 'erro', 'mensagem' => $mensagem];
    header("Location: instituicao.php");
    exit;
}

// ====================================
// Dados da instituição
// ====================================
$instituicao = [
    "nome" => trim($_POST['nome_instituicao'] ?? ''),
    "cnpj" => trim($_POST['cnpj'] ?? ''),
    "email" => trim($_POST['email_instituicao'] ?? ''),
    "telefone" => trim($_POST['telefone_instituicao'] ?? ''),
    "website" => trim($_POST['website'] ?? '') !== '' ? trim($_POST['website']) : null,
    "rua" => trim($_POST['rua'] ?? ''),
    "numero" => trim($_POST['numero'] ?? ''),
    "bairro" => trim($_POST['bairro'] ?? ''),
    "cidade" => trim($_POST['cidade'] ?? ''),
    "estado" => trim($_POST['estado'] ?? ''),
    "cep" => trim($_POST['cep'] ?? ''),
];
// Website é opcional; quando informado, precisa ser uma URL válida.
if ($instituicao['website'] !== null && !filter_var($instituicao['website'], FILTER_VALIDATE_URL)) {
    falharCadastro("Website inválido. Informe uma URL completa ou deixe o campo vazio.");
}

// Campos obrigatórios
$camposInstituicao = [
    "nome",
    "cnpj",
    "email",
    "telefone",
    "rua",
    "numero",
    "bairro",
    "cidade",
    "estado",
    "cep"
];

// ====================================
// Dados do Administrador
// ====================================
$usuario = [
    "nome" => trim($_POST['nome_adm'] ?? ''),
    "cpf" => trim($_POST['cpf'] ?? ''),
    "telefone" => trim($_POST['telefone_adm'] ?? ''),
    "email" => trim($_POST['email_adm'] ?? ''),
    "data_nascimento" => trim($_POST['data_nascimento'] ?? ''),
    "genero" => trim($_POST['genero'] ?? ''),
    "senha" => trim($_POST['senha'] ?? ''),
    "confirmar_senha" => trim($_POST['confirmar_senha'] ?? '')
];
// Campos obrigatórios
$camposUsuario = [
    "nome",
    "cpf",
    "telefone",
    "email",
    "data_nascimento",
    "genero",
    "senha",
    "confirmar_senha"
];

// ====================================
// Verificação se os campos foram todos preenchidos
// ====================================
if (
    !verificarCamposObrigatorios($instituicao, $camposInstituicao) ||
    !verificarCamposObrigatorios($usuario, $camposUsuario)
) {
    falharCadastro("Há campos obrigatórios não preenchidos.");
}

// ====================================
// Validações dos dados da instituição
// ====================================

// Verifica se o nome da instituição ja foi cadastrado
if(registroExiste($conexao, "instituicoes", "nome", $instituicao['nome'])){
    falharCadastro("Uma instituição com o mesmo nome já foi cadastrada.");
}

// Formata o CNPJ
$instituicao['cnpj'] = apenasNumeros($instituicao['cnpj']);
// Valida o CNPJ
if (strlen($instituicao['cnpj']) !== 14) {
    falharCadastro("CNPJ inválido.");
}
// Verifica se o CNPJ já foi cadastrado
if (registroExiste($conexao, "instituicoes", "cnpj", $instituicao['cnpj'])) {
    falharCadastro("CNPJ já cadastrado.");
}

// Valida o email
if (!emailValido($instituicao['email'])) {
    falharCadastro("Email da instituição inválido.");
}
// Valida se o email já foi cadastrado
if (registroExiste($conexao, "instituicoes", "email", $instituicao['email'])) {
    falharCadastro("Email já cadastrado.");
}

// Formata o telefone
$instituicao['telefone'] = apenasNumeros($instituicao['telefone']);
// Valida o telefone
if (strlen($instituicao['telefone']) !== 11) {
    falharCadastro("Telefone inválido.");
}
// Valida se o telefone ja foi cadastrado
if (registroExiste($conexao, "instituicoes", "telefone", $instituicao['telefone'])) {
    falharCadastro("Telefone já cadastrado.");
}

// Valida o Estado
if (strlen($instituicao['estado']) != 2) {
    falharCadastro("Estado inválido.");
}

// Formata o CEP 
$instituicao['cep'] = apenasNumeros($instituicao['cep']);
// Valida o CEP
if (strlen($instituicao['cep']) !== 8) {
    falharCadastro("CEP inválido.");
}

// ====================================
// Validações dos dados do usuário ADMIN
// ====================================

// Valida as senhas
if ($usuario['senha'] !== $usuario['confirmar_senha']) {
    falharCadastro("As senhas devem ser iguais.");
}
if(strlen($usuario['senha']) < 6){
    falharCadastro("A senha deve possuir pelo menos 6 caracteres.");
}

// Formata o CPF
$usuario['cpf'] = apenasNumeros($usuario['cpf']);
// Valida o CPF
if (strlen($usuario['cpf']) !== 11) {
    falharCadastro("CPF inválido.");
}
// Verifica se o CPF já foi cadastrado
if (registroExiste($conexao, "users", "cpf", $usuario['cpf'])) {
    falharCadastro("CPF já cadastrado.");
}

// Formata o telefone
$usuario['telefone'] = apenasNumeros($usuario['telefone']);
// Valida o telefone
if (strlen($usuario['telefone']) !== 11) {
    falharCadastro("Telefone inválido.");
}
// Valida se o telefone ja foi cadastrado
if (registroExiste($conexao, "users", "telefone", $usuario['telefone'])) {
    falharCadastro("Telefone já cadastrado.");
}

// Valida o email
if (!emailValido($usuario['email'])) {
    falharCadastro("Email do usuário inválido.");
}
// Verifica se o email já foi cadastrado 
if (registroExiste($conexao, "users", "email", $usuario['email'])) {
    falharCadastro("Email do usuário já cadastrado.");
}

try {
    $conexao->begin_transaction();

    $sql = "INSERT INTO instituicoes(
        nome,
        cnpj,
        email,
        telefone,
        website,
        rua,
        numero,
        bairro,
        cidade,
        estado,
        cep
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtInstituicao = $conexao->prepare($sql);
    $stmtInstituicao->bind_param("ssssssissss", ...array_values($instituicao));
    $stmtInstituicao->execute();
    $stmtInstituicao->close();

    // Pega o id que acabou de ser inserido na instituição
    $instituicao_id = $conexao->insert_id;

    // Array com os dados que serão inseridos
    $dadosUsuario = [
        "nome" => $usuario['nome'],
        "cpf" => $usuario['cpf'],
        "data_nascimento" => $usuario['data_nascimento'],
        "genero" => $usuario['genero'],
        "telefone" => $usuario['telefone'],
        "email" => $usuario['email'],
        "senha_hash" => password_hash($usuario['senha'], PASSWORD_DEFAULT),     // Faz o hash da senha
        "cargo_id" => 1,    // Cargo de Admin
        "instituicao_id" => $instituicao_id
    ];

    $sql = "INSERT INTO users(
        nome,
        cpf,
        data_nascimento,
        genero,
        telefone,
        email,
        senha_hash,
        cargo_id,
        instituicao_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtUsuario = $conexao->prepare($sql);
    $stmtUsuario->bind_param("sssssssii", ...array_values($dadosUsuario));
    $stmtUsuario->execute();
    $stmtUsuario->close();

    $conexao->commit();

    $_SESSION['feedback_cadastro'] = [
        'tipo' => 'sucesso',
        'mensagem' => 'Instituição cadastrada com sucesso! Agora você já pode entrar com o e-mail e a senha do administrador.'
    ];
    header("Location: ../auth/login.php");
    exit;
} catch (Throwable $e) {
    $conexao->rollback();
    error_log('Erro ao cadastrar instituição: ' . $e->getMessage());
    falharCadastro("Não foi possível concluir o cadastro agora. Confira os dados e tente novamente.");
}
?>