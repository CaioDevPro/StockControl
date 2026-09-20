<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Movimentação - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <h1>Nova Movimentação</h1>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/?rota=movimentacoes/criar" method="post">
        <?= csrfInput() ?>

        <label>Produto:</label><br>
        <select name="id_produto" required>
            <option value="">-- Selecione --</option>
            <?php foreach ($produtos as $produto): ?>
                <option value="<?= (int) $produto['id'] ?>">
                    <?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?> (estoque atual: <?= (int) $produto['qtd'] ?>)
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Tipo:</label>
        <div class="form-radios">
            <label><input type="radio" name="tipo" value="entrada" required> Entrada</label>
            <label><input type="radio" name="tipo" value="saida"> Saída</label>
        </div><br>

        <label>Quantidade:</label><br>
        <input type="number" name="qtd" min="1" required><br><br>

        <button type="submit">Registrar</button>
    </form>

    <div class="form-footer">
        <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=movimentacoes">Ver histórico de movimentações</a>
    </div>
</body>
</html>
