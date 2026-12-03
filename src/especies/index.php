<?php
session_start();

include "../includes/conexao.php";
include "../includes/funcoes.php";
include "../includes/autenticacao.php";

// ====================================
// Verificações de sessão
// ====================================

// Verifica se ja existe uma sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Verifica a permissão que o usuário possui
requireNivel(40);

// ====================================
// Filtros
// ====================================

// Pega os filtros enviados pelo metódo GET
$nomeFiltrado = trim($_GET['nome'] ?? "");
$categoriaFiltrado = trim($_GET['categoria'] ?? "");
$classAlimentarFiltrado = trim($_GET['class_alimentar'] ?? "");
$riscoFiltrado = trim($_GET['risco_extincao'] ?? "");

// Pega os filtros que são de outras tabelas
$categorias = selectTabela($conexao, "categorias");
$classificacoes = selectTabela($conexao, "classificacao_alimentar");
$riscos = selectTabela($conexao, "risco_extincao");

// Faz o SELECT dos Espécies
$sql = "SELECT 
    especies.id,
    especies.nome_popular,
    especies.nome_cientifico,
    especies.origem,

    categorias.id AS categoria_id,
    categorias.nome AS categoria_nome,

    classificacao_alimentar.id AS classificacao_alimentar_id,
    classificacao_alimentar.nome AS classificacao_alimentar_nome,

    risco_extincao.id AS risco_extincao_id,
    risco_extincao.nome AS risco_extincao_nome
FROM especies
INNER JOIN categorias ON categorias.id = especies.categoria_id
INNER JOIN classificacao_alimentar ON classificacao_alimentar.id = especies.classificacao_alimentar_id
INNER JOIN risco_extincao ON risco_extincao.id = especies.risco_extincao_id
WHERE 1=1";

// Declara os parâmetros e tipos iniciais da pesquisa
$params = [];
$types = "";

$stmt = $conexao->prepare($sql);
if (!empty($types) && !empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espécies | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/dashboard_global.css">
    <link rel="stylesheet" href="../../assets/css/tabelas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php include "../includes/fonte.php" ?>
</head>

<body>
    <?php include "../includes/dashboard-header.php" ?>
    <main>
        <section>
            <h1>Gerenciamento de Espécies</h1>
            <a class="botao-cadastro" href="../especies/cadastrar_especie.php">Cadastrar Espécie</a>

            <form action="index.php" method="get" data-filtros-tabela>
                <label for="nome">Nome</label>
                <input type="text" data-pesquisa="nome" data-campos="nome_popular,nome_cientifico" name="nome" id="nome" placeholder="Pesquisar por nome científico ou popular" value="<?= htmlspecialchars($nomeFiltrado) ?>">

                <label for="categoria">Categoria</label>
                <select name="categoria" id="categoria">
                    <option value="">Todos</option>
                    <?php while ($categoria = $categorias->fetch_assoc()): ?>
                        <option value="<?= $categoria['id'] ?>" <?= ($categoriaFiltrado == $categoria['id']) ? "selected" : "" ?>><?= htmlspecialchars($categoria['nome']) ?></option>
                    <?php endwhile; ?>
                </select>

                <label for="class_alimentar">Classificação Alimentar</label>
                <select name="class_alimentar" id="class_alimentar">
                    <option value="">Todos</option>
                    <?php while ($classificacao = $classificacoes->fetch_assoc()): ?>
                        <option value="<?= $classificacao['id'] ?>" <?= ($classAlimentarFiltrado == $classificacao['id']) ? "selected" : "" ?>><?= htmlspecialchars($classificacao['nome']) ?></option>
                    <?php endwhile; ?>
                </select>

                <label for="risco_extincao">Risco de Extinção</label>
                <select name="risco_extincao" id="risco_extincao">
                    <option value="">Todos</option>
                    <?php while ($risco = $riscos->fetch_assoc()): ?>
                        <option value="<?= $risco['id'] ?>" <?= ($riscoFiltrado == $risco['id']) ? "selected" : "" ?>><?= htmlspecialchars($risco['nome']) ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit">Pesquisar</button>
                <button type="button" data-limpar-filtros>Limpar filtros</button>
            </form>

            <table border="1" id="tabela">
                <thead>
                    <tr>
                        <th>Nome Popular</th>
                        <th>Nome Científico</th>
                        <th>Origem</th>
                        <th>Categoria</th>
                        <th>Classificação Alimentar</th>
                        <th>Risco de Extinção</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($especie = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-campo="nome_popular"><?= htmlspecialchars($especie['nome_popular']) ?></td>
                                <td data-campo="nome_cientifico"><?= htmlspecialchars($especie['nome_cientifico']) ?></td>
                                <td><?= htmlspecialchars($especie['origem']) ?></td>
                                <td data-campo="categoria" data-valor="<?= htmlspecialchars($especie['categoria_id']) ?>"><?= htmlspecialchars($especie['categoria_nome']) ?></td>
                                <td data-campo="class_alimentar" data-valor="<?= htmlspecialchars($especie['classificacao_alimentar_id']) ?>"><?= htmlspecialchars($especie['classificacao_alimentar_nome']) ?></td>
                                <td data-campo="risco_extincao" data-valor="<?= htmlspecialchars($especie['risco_extincao_id']) ?>"><?= htmlspecialchars($especie['risco_extincao_nome']) ?></td>
                                <td><a href="mostrar_especie.php?id=<?= htmlspecialchars($especie['id']) ?>" class="acao-visualizar acao-visualizar"><i class="fa-solid fa-eye" aria-hidden="true"></i> <i class="fa-solid fa-eye" aria-hidden="true"></i> Ver informações</a> <a href="editar_especie.php?id=<?= htmlspecialchars($especie['id']) ?>" class="acao-editar acao-editar"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Editar</a></td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7">Nenhuma espécie encontrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </section>
    </main>
    <?php include "../includes/dashboard-footer.php" ?>

    <script src="../../assets/js/tabela.js"></script>
</body>

</html>