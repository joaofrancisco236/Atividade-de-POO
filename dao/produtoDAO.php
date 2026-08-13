<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Produto.php';

class ProdutoDAO
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function cadastrar(Produto $produto)
    {
        $sql = "INSERT INTO produtos
                (nome, preco, quantidade, estoque_minimo,
                 id_categoria, id_fornecedor)
                VALUES
                (:nome, :preco, :quantidade, :estoque_minimo,
                 :id_categoria, :id_fornecedor)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $produto->getNome(),
            ':preco' => $produto->getPreco(),
            ':quantidade' => $produto->getQuantidade(),
            ':estoque_minimo' => $produto->getEstoqueMinimo(),
            ':id_categoria' => $produto->getIdCategoria(),
            ':id_fornecedor' => $produto->getIdFornecedor()
        ]);
    }

    public function listar()
    {
        $sql = "SELECT
                    p.id,
                    p.nome AS produto,
                    p.preco,
                    p.quantidade,
                    p.estoque_minimo,
                    c.nome AS categoria,
                    f.nome AS fornecedor
                FROM produtos p
                INNER JOIN categorias c
                    ON p.id_categoria = c.id
                INNER JOIN fornecedores f
                    ON p.id_fornecedor = f.id
                ORDER BY p.id";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM produtos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar(Produto $produto)
    {
        $sql = "UPDATE produtos SET
                    nome = :nome,
                    preco = :preco,
                    quantidade = :quantidade,
                    estoque_minimo = :estoque_minimo,
                    id_categoria = :id_categoria,
                    id_fornecedor = :id_fornecedor
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $produto->getNome(),
            ':preco' => $produto->getPreco(),
            ':quantidade' => $produto->getQuantidade(),
            ':estoque_minimo' => $produto->getEstoqueMinimo(),
            ':id_categoria' => $produto->getIdCategoria(),
            ':id_fornecedor' => $produto->getIdFornecedor(),
            ':id' => $produto->getId()
        ]);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM produtos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    public function listarCategorias()
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM categorias ORDER BY nome"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarFornecedores()
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM fornecedores ORDER BY nome"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}