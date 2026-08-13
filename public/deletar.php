<?php

require_once __DIR__ . '/../dao/ProdutoDAO.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $dao = new ProdutoDAO();

    $dao->excluir($id);
}

header("Location: index.php");
exit;