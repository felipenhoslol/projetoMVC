<?php


class Produto {

    private $id;
    private $nome;
    private $preco;
    private $categoria;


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

    public function getCategoria() {
        return $this->categoria;
    }
    public function setCategoria($categoria) {
        $this->categoria = $categoria;
    }


    public function inserir() {
        try {
            $pdo = Conexao::getConexao();
            
            $sql = "INSERT INTO produtos (nome, preco, categoria) VALUES (:nome, :preco, :categoria)";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':preco', $this->preco);
            $stmt->bindValue(':categoria', $this->categoria);
            
            $stmt->execute();
            return true;
            
        } catch (PDOException $e) {
            echo "Erro ao inserir produto: " . $e->getMessage();
            return false;
        }
    }

    public function buscarTodos() {
        try {
            $pdo = Conexao::getConexao();
            $sql = "SELECT * FROM produtos ORDER BY nome";
            $stmt = $pdo->query($sql);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erro ao buscar produtos: " . $e->getMessage();
            return [];
        }
    }

    public function buscarPorId($id) {
        try {
            $pdo = Conexao::getConexao();
            $sql = "SELECT * FROM produtos WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erro ao buscar produto por ID: " . $e->getMessage();
            return false;
        }
    }

    public function atualizar() {
        try {
            $pdo = Conexao::getConexao();
            $sql = "UPDATE produtos SET nome = :nome, preco = :preco, categoria = :categoria WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':preco', $this->preco);
            $stmt->bindValue(':categoria', $this->categoria);
            $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
            
            $stmt->execute();
            return true;
            
        } catch (PDOException $e) {
            echo "Erro ao atualizar produto: " . $e->getMessage();
            return false;
        }
    }

    public function deletar($id) {
        try {
            $pdo = Conexao::getConexao();
            $sql = "DELETE FROM produtos WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
            
        } catch (PDOException $e) {
            echo "Erro ao deletar produto: " . $e->getMessage();
            return false;
        }
    }
}