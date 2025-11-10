<?php

class Conexao {
    
    private static $host = 'localhost';
    private static $dbname = 'loja_mvc';
    private static $user = 'root';
    private static $pass = '';
    
    private static $instancia = null;

    public static function getConexao() {
        if (self::$instancia === null) {
            try {
                $dsn = 'mysql:host=' . self::$host . ';dbname=' . self::$dbname . ';charset=utf8';
                
                self::$instancia = new PDO($dsn, self::$user, self::$pass);
                
                self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
            } catch (PDOException $e) {
                die('Erro de Conexão: ' . $e->getMessage());
            }
        }
        
        return self::$instancia;
    }
}