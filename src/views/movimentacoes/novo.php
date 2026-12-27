<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova movimentação - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/formulario.css">
    <script defer src="<?= BASE_URL ?>/js/gestao.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/gestao.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page cadastro-item gestao-form">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Nova movimentação</h1>
                <p class="dashboard-welcome">Registre uma entrada ou saída de estoque. Todos os campos são obrigatórios.</p>
            </div>
            <a class="voltar" href="<?= BASE_URL ?>/?rota=movimentacoes">← Voltar ao histórico</a>
        </header>
        <?php if (isset($_GET['erro'])): ?>
            <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (empty($produtos)): ?>
            <p>Cadastre um produto antes de movimentar o estoque. <a href="<?= BASE_URL ?>/?rota=produtos/novo">Novo produto</a></p>
        <?php else: ?>
        <form class="form-cadastro" action="<?= BASE_URL ?>/?rota=movimentacoes/criar" method="post">
            <?= csrfInput() ?>
            <div class="campos">
                <div class="campo inteiro">
                    <label for="id_produto">Produto</label>
                    <select name="id_produto" id="id_produto" required>
                        <option value="">Selecione um produto</option>
                        <?php foreach ($produtos as $produto): ?>
                            <option value="<?= (int)$produto['id'] ?>" data-estoque="<?= (int)$produto['qtd'] ?>">
                                <?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?> · Estoque: <?= (int)$produto['qtd'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo">
                    <label for="tipo">Tipo de movimentação</label>
                    <select name="tipo" id="tipo" required>
                        <option value="">Selecione o tipo</option>
                        <option value="entrada">Entrada</option>
                        <option value="saida">Saída</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="qtd">Quantidade</label>
                    <input name="qtd" id="qtd" type="number" min="1" max="2147483647" inputmode="numeric" placeholder="Ex.: 5" required>
                </div>
            </div>
            <p id="saldo" role="status"></p>
            <div class="form-acoes">
                <a href="<?= BASE_URL ?>/?rota=movimentacoes">Cancelar</a>
                <button type="submit">Registrar movimentação</button>
            </div>
        </form>
        <?php endif; ?>
    </main>
</body>
</html>
