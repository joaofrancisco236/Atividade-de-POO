<?php

require_once __DIR__ . '/../dao/ProdutoDAO.php';

$dao = new ProdutoDAO();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$dados = $dao->buscarPorId($id);

if (!$dados) {
    die("Produto não encontrado.");
}

$categorias = $dao->listarCategorias();
$fornecedores = $dao->listarFornecedores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produto = new Produto();

    $produto->setId($id);
    $produto->setNome($_POST['nome']);
    $produto->setPreco($_POST['preco']);
    $produto->setQuantidade($_POST['quantidade']);
    $produto->setEstoqueMinimo($_POST['estoque_minimo']);
    $produto->setIdCategoria($_POST['id_categoria']);
    $produto->setIdFornecedor($_POST['id_fornecedor']);

    $dao->atualizar($produto);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Editar Produto</h1>

<form method="POST">

    <label>Nome:</label>

    <input type="text"
           name="nome"
           value="<?= htmlspecialchars($dados['nome']) ?>"
           required>

    <label>Preço:</label>

    <input type="number"
           name="preco"
           step="0.01"
           min="0"
           value="<?= $dados['preco'] ?>"
           required>

    <label>Quantidade:</label>

    <input type="number"
           name="quantidade"
           min="0"
           value="<?= $dados['quantidade'] ?>"
           required>

    <label>Estoque mínimo:</label>

    <input type="number"
           name="estoque_minimo"
           min="0"
           value="<?= $dados['estoque_minimo'] ?>"
           required>

    <label>Categoria:</label>

    <select name="id_categoria">

        <?php foreach ($categorias as $categoria): ?>

        <option
            value="<?= $categoria['id'] ?>"
            <?= $categoria['id'] == $dados['id_categoria']
                ? 'selected' : '' ?>>

            <?= htmlspecialchars($categoria['nome']) ?>

        </option>

        <?php endforeach; ?>

    </select>

    <label>Fornecedor:</label>

    <select name="id_fornecedor">

        <?php foreach ($fornecedores as $fornecedor): ?>

        <option
            value="<?= $fornecedor['id'] ?>"
            <?= $fornecedor['id'] == $dados['id_fornecedor']
                ? 'selected' : '' ?>>

            <?= htmlspecialchars($fornecedor['nome']) ?>

        </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">
        Salvar Alterações
    </button>

</form>

<br>

<a href="index.php">Voltar</a>

</div>

</body>
</html>