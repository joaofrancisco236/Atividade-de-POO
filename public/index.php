<?php

require_once __DIR__ . '/../dao/ProdutoDAO.php';

$dao = new ProdutoDAO();
$produtos = $dao->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Supermercado - Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h1>Produtos do Supermercado</h1>

    <a class="botao cadastrar" href="criar.php">
        + Cadastrar Produto
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Produto</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Estoque Mínimo</th>
            <th>Categoria</th>
            <th>Fornecedor</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($produtos as $produto): ?>

        <tr>

            <td><?= $produto['id'] ?></td>

            <td>
                <?= htmlspecialchars($produto['produto']) ?>
            </td>

            <td>
                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
            </td>

            <td><?= $produto['quantidade'] ?></td>

            <td><?= $produto['estoque_minimo'] ?></td>

            <td>
                <?= htmlspecialchars($produto['categoria']) ?>
            </td>

            <td>
                <?= htmlspecialchars($produto['fornecedor']) ?>
            </td>

            <td>

                <a class="botao editar"
                   href="editar.php?id=<?= $produto['id'] ?>">
                    Editar
                </a>

                <a class="botao excluir"
                   href="deletar.php?id=<?= $produto['id'] ?>"
                   onclick="return confirm('Deseja excluir este produto?')">
                    Excluir
                </a>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>