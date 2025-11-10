<?php

define('BASE_PATH', __DIR__);

$controllerNome = 'ProdutoController';
$metodoNome = 'listar';
$parametros = [];

if (isset($_GET['url'])) {
    $url = $_GET['url'];
    $partes = explode('/', rtrim($url, '/'));

    if (isset($partes[0]) && !empty($partes[0])) {
        $controllerNome = ucfirst($partes[0]) . 'Controller';
    }

    if (isset($partes[1]) && !empty($partes[1])) {
        $metodoNome = $partes[1];
    }

    if (count($partes) > 2) {
        $parametros = array_slice($partes, 2);
    }
}

$arquivoController = BASE_PATH . '/controllers/' . $controllerNome . '.php';

if (file_exists($arquivoController)) {
    require_once $arquivoController;

    if (class_exists($controllerNome)) {
        $controller = new $controllerNome();

        if (method_exists($controller, $metodoNome)) {
            call_user_func_array([$controller, $metodoNome], $parametros);
        } else {
            echo "Erro: Método '$metodoNome' não encontrado no controller '$controllerNome'.";
        }
    } else {
        echo "Erro: Classe controller '$controllerNome' não encontrada.";
    }
} else {
    echo "Erro: Arquivo controller '$arquivoController' não encontrado.";
}