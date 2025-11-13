<?php

require_once "models/Produto.php";

class ProdutoController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        $produto = new Produto($this->conn);
        $result = $produto->listar();
        include "views/produtos/index.php";
    }

    public function create() {
        if ($_POST) {
            $produto = new Produto($this->conn);
            $produto->nome = $_POST['nome'];
            $produto->preco = $_POST['preco'];
            $produto->categoria = $_POST['categoria'];
            $produto->criar();
            header("Location: index.php");
        }
        include "views/produtos/create.php";
    }

    public function delete($id) {
        $produto = new Produto($this->conn);
        $produto->excluir($id);
        header("Location: index.php");
    }

    public function edit($id) {
        $produto = new Produto($this->conn);
        $data = $produto->buscarPorId($id);

        if ($_POST) {
            $produto->id = $id;
            $produto->nome = $_POST['nome'];
            $produto->preco = $_POST['preco'];
            $produto->categoria = $_POST['categoria'];
            $produto->atualizar();
            header("Location: index.php");
        }

        include "views/produtos/edit.php";
    }
}

?>
