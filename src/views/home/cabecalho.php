<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pagina ?> - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/index_style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/home_style.css?v=3">
</head>
<body class="login-page publica">
    <a class="pular" href="#conteudo">Pular para o conteúdo</a>
<header class="login-header">
        <a class="login-brand" href="<?= BASE_URL ?>/?rota=home" aria-label="StockControl, início">
            <span class="brand-icon" aria-hidden="true">S</span>
            <span class="brand-name">StockControl</span>
        </a>
        <nav aria-label="Navegação principal">
            <a href="<?= BASE_URL ?>/?rota=home" <?= $pagina === 'Início' ? 'aria-current="page"' : '' ?>>Início</a>
            <a href="<?= BASE_URL ?>/?rota=sobre" <?= $pagina === 'Sobre' ? 'aria-current="page"' : '' ?>>Sobre</a>
            <a class="botao" href="<?= BASE_URL ?>/?rota=login">Entrar</a>
        </nav>
    </header>
