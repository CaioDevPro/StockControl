<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <h1>Editar Categoria</h1>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/?rota=categorias/atualizar" method="post">
        <?= csrfInput() ?>
        <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" maxlength="30" value="<?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <div class="form-footer">
        <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=categorias">Cancelar e voltar</a>
    </div>
</body>
</html>
