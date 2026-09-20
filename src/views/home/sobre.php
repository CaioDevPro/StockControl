<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/home_style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/animation.css">
</head>
<body>
    <header>
        <h1>Stock Control</h1>
        <div class="menu">
            <a href="<?= BASE_URL ?>/?rota=home">Início</a>
            <a href="<?= BASE_URL ?>/?rota=login">Login</a>
            <a href="<?= BASE_URL ?>/?rota=sobre">Sobre</a>
        </div>
    </header>

    <div class="container">
        <br>
        <h2>Sobre o Stock Control</h2>
        <br>
        <p>
            O <b>Stock Control</b> é um sistema de controle de estoque desenvolvido como
            projeto acadêmico para a disciplina de Web 2. Ele permite cadastrar, consultar,
            editar e excluir produtos, categorias e fornecedores, além de registrar entradas
            e saídas de estoque através de um histórico de movimentações.
        </p>
        <br>
        <h3>Principais funcionalidades</h3>
        <br>
        <ul class="sobre-lista">
            <li>Cadastro e gerenciamento de produtos, categorias e fornecedores</li>
            <li>Controle de entradas e saídas com histórico completo de movimentações</li>
            <li>Alertas automáticos de produtos com estoque abaixo do mínimo</li>
            <li>Painel administrativo com indicadores gerais do sistema</li>
            <li>Controle de acesso por perfil (administrador e usuário comum)</li>
        </ul>
        <br>
        <h3>Tecnologias utilizadas</h3>
        <br>
        <p class="sobre-tecnologias">
            PHP puro (arquitetura MVC), MySQL/MariaDB com PDO e prepared statements,
            HTML5 e CSS3.
        </p>
    </div>

    <footer>
        <h4>StockControl - Projeto Web 2</h4>
        <p>Equipe: Caio e Edrey</p>
    </footer>
</body>
</html>
