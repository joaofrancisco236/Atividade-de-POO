<?php

class Produto
{
    private $id;
    private $nome;
    private $preco;
    private $quantidade;
    private $estoque_minimo;
    private $id_categoria;
    private $id_fornecedor;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function setPreco($preco) {
        $this->preco = $preco;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function getEstoqueMinimo() {
        return $this->estoque_minimo;
    }

    public function setEstoqueMinimo($estoque_minimo) {
        $this->estoque_minimo = $estoque_minimo;
    }

    public function getIdCategoria() {
        return $this->id_categoria;
    }

    public function setIdCategoria($id_categoria) {
        $this->id_categoria = $id_categoria;
    }

    public function getIdFornecedor() {
        return $this->id_fornecedor;
    }

    public function setIdFornecedor($id_fornecedor) {
        $this->id_fornecedor = $id_fornecedor;
    }
}