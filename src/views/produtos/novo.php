<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <h1>Novo Produto</h1>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/?rota=produtos/criar" method="post">
        <?= csrfInput() ?>

        <label>Descrição:</label><br>
        <input type="text" name="descricao" required><br><br>

        <label>Quantidade inicial:</label><br>
        <input type="number" name="qtd" min="0" value="0"><br><br>

        <label>Estoque mínimo:</label><br>
        <input type="number" name="estoque_minimo" min="0" value="0"><br><br>

        <label>Preço:</label><br>
        <input type="number" step="0.01" min="0" name="preco" value="0"><br><br>

        <label>Categoria:</label><br>
        <select name="id_categoria">
            <option value="">-- Nenhuma --</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>"><?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Fornecedor:</label><br>
        <select name="id_fornecedor">
            <option value="">-- Nenhum --</option>
            <?php foreach ($fornecedores as $fornecedor): ?>
                <option value="<?= (int) $fornecedor['id'] ?>"><?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Salvar</button>
    </form>

    <div class="form-footer">
        <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=produtos">Ver produtos cadastrados</a>
    </div>
</body>
</html>
