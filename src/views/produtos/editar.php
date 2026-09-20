<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <h1>Editar Produto</h1>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/?rota=produtos/atualizar" method="post">
        <?= csrfInput() ?>
        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">

        <label>Descrição:</label><br>
        <input type="text" name="descricao" value="<?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>

        <?php /*
            Quantidade é somente leitura: o saldo só muda por movimentação,
            para o histórico continuar sendo a única fonte da verdade do estoque.
        */ ?>
        <label>Quantidade em estoque:</label><br>
        <input type="number" value="<?= (int) $produto['qtd'] ?>" disabled>
        <p class="pagina-subtitulo">
            Para alterar o estoque, registre uma
            <a href="<?= BASE_URL ?>/?rota=movimentacoes/novo">movimentação de entrada ou saída</a>.
        </p><br>

        <label>Estoque mínimo:</label><br>
        <input type="number" name="estoque_minimo" min="0" value="<?= (int) $produto['estoque_minimo'] ?>"><br><br>

        <label>Preço:</label><br>
        <input type="number" step="0.01" min="0" name="preco" value="<?= htmlspecialchars((string) $produto['preco'], ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Categoria:</label><br>
        <select name="id_categoria">
            <option value="">-- Nenhuma --</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>" <?= ((int) $produto['id_categoria'] === (int) $categoria['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Fornecedor:</label><br>
        <select name="id_fornecedor">
            <option value="">-- Nenhum --</option>
            <?php foreach ($fornecedores as $fornecedor): ?>
                <option value="<?= (int) $fornecedor['id'] ?>" <?= ((int) $produto['id_fornecedor'] === (int) $fornecedor['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <div class="form-footer">
        <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=produtos">Cancelar e voltar</a>
    </div>
</body>
</html>
