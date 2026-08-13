<?php

require_once __DIR__ . '/../dao/ProdutoDAO.php';

$dao = new ProdutoDAO();

$categorias = $dao->listarCategorias();
$fornecedores = $dao->listarFornecedores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produto = new Produto();

    $produto->setNome($_POST['nome']);
    $produto->setPreco($_POST['preco']);
    $produto->setQuantidade($_POST['quantidade']);
    $produto->setEstoqueMinimo($_POST['estoque_minimo']);
    $produto->setIdCategoria($_POST['id_categoria']);
    $produto->setIdFornecedor($_POST['id_fornecedor']);

    $dao->cadastrar($produto);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Cadastrar Produto</h1>

<form method="POST">

    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Preço:</label>
    <input type="number" name="preco"
           step="0.01" min="0" required>

    <label>Quantidade:</label>
    <input type="number" name="quantidade"
           min="0" required>

    <label>Estoque mínimo:</label>
    <input type="number" name="estoque_minimo"
           min="0" required>

    <label>Categoria:</label>

    <select name="id_categoria" required>

        <?php foreach ($categorias as $categoria): ?>

            <option value="<?= $categoria['id'] ?>">
                <?= htmlspecialchars($categoria['nome']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <label>Fornecedor:</label>

    <select name="id_fornecedor" required>

        <?php foreach ($fornecedores as $fornecedor): ?>

            <option value="<?= $fornecedor['id'] ?>">
                <?= htmlspecialchars($fornecedor['nome']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">
        Cadastrar
    </button>

</form>

<br>

<a href="index.php">Voltar</a>

</div>

</body>
</html>