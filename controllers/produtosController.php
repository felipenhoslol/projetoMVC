<?php

require_once BASE_PATH . '/models/Produto.php';
require_once BASE_PATH . '/config/Conexao.php';

class ProdutosController {

    public function listar() {
        $produtoModel = new Produto();
        $produtos = $produtoModel->buscarTodos();

        require_once BASE_PATH . '/views/produtos/listar.php';
    }

    public function adicionar() {
        $produto = ['id' => '', 'nome' => '', 'preco' => '', 'categoria' => ''];
        require_once BASE_PATH . '/views/produtos/formulario.php';
    }

    public function editar($params) {
        $id = $params[0];
        
        $produtoModel = new Produto();
        $produto = $produtoModel->buscarPorId($id);

        require_once BASE_PATH . '/views/produtos/formulario.php';
    }

    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produtoModel = new Produto();
            
            $produtoModel->setNome($_POST['nome']);
            $produtoModel->setPreco($_POST['preco']);
            $produtoModel->setCategoria($_POST['categoria']);
            
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                $produtoModel->setId($_POST['id']);
                $produtoModel->atualizar();
            } 
            else {
                $produtoModel->inserir();
            }
            
            header('Location: /projeto-mvc/produtos/listar');
            exit();
        }
    }

    public function excluir($params) {
        $id = $params[0];
        
        $produtoModel = new Produto();
        $produtoModel->deletar($id);
        
        header('Location: /projeto-mvc/produtos/listar');
        exit();
    }
}