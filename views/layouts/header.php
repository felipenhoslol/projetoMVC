<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Produtos [RETRO]</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💾</text></svg>">
    
    <style>
        /* Estilização Retrô - Preto e Laranja */

        :root {
            --cor-fundo-principal: #1a1a1a;   /* Fundo preto bem escuro */
            --cor-texto-principal: #e0e0e0;   /* Texto cinza claro */
            --cor-destaque-laranja: #ff8c00;  /* Laranja vibrante */
            --cor-destaque-hover: #ffad42;    /* Laranja mais claro para hover */
            --cor-borda: #444;                /* Borda cinza escura */
            --cor-tabela-header: #333;        /* Fundo do cabeçalho da tabela */
            --cor-tabela-linha-hover: #2a2a2a;/* Fundo da linha da tabela no hover */
            --cor-sucesso: #28a745;           /* Verde (manter para indicações de sucesso) */
            --cor-perigo: #dc3545;            /* Vermelho (manter para exclusão) */
            --raio-borda: 3px;                /* Bordas mais quadradas */
            --sombra-padrao: 0 4px 8px rgba(0,0,0,0.4); /* Sombra mais marcada */
            --font-mono: 'Consolas', 'Monaco', 'Andale Mono', 'Ubuntu Mono', monospace; /* Fonte mono para retro */
        }

        body {
            font-family: var(--font-mono); /* Fonte mono para o toque retrô */
            margin: 0;
            padding: 0;
            background-color: var(--cor-fundo-principal);
            color: var(--cor-texto-principal);
            line-height: 1.5;
            letter-spacing: 0.5px; /* Leve espaçamento para estilo de terminal */
        }

        main {
            max-width: 900px;
            margin: 40px auto; /* Um pouco mais de margem */
            padding: 0 25px;
        }

        header {
            background-color: var(--cor-fundo-principal);
            border-bottom: 2px solid var(--cor-destaque-laranja); /* Linha laranja marcante */
            padding: 25px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.5rem; /* Título maior */
            color: var(--cor-destaque-laranja);
            text-shadow: 0 0 8px rgba(255,140,0,0.7); /* Efeito neon leve */
        }

        nav {
            margin-top: 20px;
        }

        nav a {
            text-decoration: none;
            color: var(--cor-destaque-laranja);
            font-weight: bold;
            padding: 10px 15px;
            border: 1px solid var(--cor-destaque-laranja); /* Borda laranja */
            border-radius: var(--raio-borda);
            transition: background-color 0.2s ease, color 0.2s ease;
            margin: 0 8px; /* Espaço entre os links */
        }

        nav a:hover {
            background-color: var(--cor-destaque-laranja);
            color: var(--cor-fundo-principal); /* Texto preto no hover */
        }

        h2 {
            border-bottom: 2px solid var(--cor-destaque-laranja);
            padding-bottom: 8px;
            margin-top: 30px;
            color: var(--cor-destaque-laranja);
            text-shadow: 0 0 5px rgba(255,140,0,0.5); /* Efeito neon leve */
        }

        /* --- Estilo da Tabela --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            box-shadow: var(--sombra-padrao);
            border-radius: var(--raio-borda);
            overflow: hidden;
            background-color: #222; /* Fundo da tabela mais escuro */
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--cor-borda);
        }

        thead th {
            background-color: var(--cor-tabela-header);
            font-weight: bold;
            color: var(--cor-destaque-laranja);
            text-transform: uppercase; /* Para um visual mais retrô */
        }

        tbody tr:hover {
            background-color: var(--cor-tabela-linha-hover);
        }

        /* --- Links de Ação na Tabela --- */
        td a {
            text-decoration: none;
            color: var(--cor-destaque-laranja);
            font-weight: bold;
            margin-right: 15px;
            transition: color 0.2s ease;
        }

        td a:hover {
            color: var(--cor-destaque-hover);
            text-decoration: underline;
        }

        /* Link de Excluir */
        td a[href*="excluir"] {
            color: var(--cor-perigo);
        }

        /* --- Estilo do Formulário --- */
        form {
            background-color: #222; /* Fundo do formulário mais escuro */
            padding: 30px;
            border-radius: var(--raio-borda);
            box-shadow: var(--sombra-padrao);
            margin-top: 30px;
            border: 1px solid var(--cor-borda); /* Borda para demarcar */
        }

        form div {
            margin-bottom: 20px;
        }

        form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--cor-destaque-laranja);
        }

        form input[type="text"],
        form input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--cor-borda);
            border-radius: var(--raio-borda);
            box-sizing: border-box;
            font-size: 1rem;
            background-color: #333; /* Fundo do input escuro */
            color: var(--cor-texto-principal);
            font-family: var(--font-mono);
        }

        form input:focus {
            border-color: var(--cor-destaque-laranja);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,140,0,0.3); /* Sombra laranja ao focar */
        }

        /* --- Botões --- */
        form button {
            background-color: var(--cor-destaque-laranja);
            color: var(--cor-fundo-principal);
            padding: 14px 25px;
            border: none;
            border-radius: var(--raio-borda);
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: bold;
            transition: background-color 0.2s ease, color 0.2s ease;
            text-transform: uppercase; /* Estilo retrô */
        }

        form button:hover {
            background-color: var(--cor-destaque-hover);
            color: var(--cor-fundo-principal); /* Garante o preto no hover */
        }

        /* --- Rodapé (removido) --- */
        /* O footer agora será vazio no footer.php */
    </style>
</head>
<body>
    <header>
        <h1>Gerenciador de Produtos</h1>
        <nav>
            <a href="/projeto-mvc/produtos/listar">Listar Produtos</a>
            <a href="/projeto-mvc/produtos/adicionar">Adicionar Produto</a>
        </nav>
    </header>
    <main>