<?php $titulo = $edicao ? 'Editar categoria' : 'Nova categoria'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo ?> - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/formulario.css">
    <script defer src="<?= BASE_URL ?>/js/categorias.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/categorias.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page cadastro-item cadastro-categoria">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1><?= $titulo ?></h1>
                <p class="dashboard-welcome"><?= $edicao ? 'Atualize o nome da categoria.' : 'Crie uma categoria para organizar seus produtos.' ?></p>
            </div>
            <a class="voltar" href="<?= BASE_URL ?>/?rota=categorias">← Voltar para categorias</a>
        </header>
        <?php if (isset($_GET['erro'])): ?>
            <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="form-cadastro" action="<?= BASE_URL ?>/?rota=categorias/<?= $edicao ? 'atualizar' : 'criar' ?>" method="post">
            <?= csrfInput() ?>
            <?php if ($edicao): ?>
                <input type="hidden" name="id" value="<?= (int)$categoria['id'] ?>">
            <?php endif; ?>
            <div class="campo">
                <label for="nome">Nome da categoria <span>(obrigatório)</span></label>
                <input id="nome" name="nome" maxlength="30" required placeholder="Ex.: Periféricos"
                       value="<?= $edicao ? htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') : '' ?>"
                       aria-describedby="limite nome-erro">
                <small id="limite">Até 30 caracteres.</small>
                <small id="nome-erro" class="erro" role="alert" hidden></small>
            </div>
            <div class="form-acoes">
                <a href="<?= BASE_URL ?>/?rota=categorias">Cancelar</a>
                <button type="submit"><?= $edicao ? 'Salvar alterações' : 'Salvar categoria' ?></button>
            </div>
        </form>
    </main>
</body>
</html>
