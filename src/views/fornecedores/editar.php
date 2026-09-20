<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Fornecedor - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <h1>Editar Fornecedor</h1>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/?rota=fornecedores/atualizar" method="post">
        <?= csrfInput() ?>
        <input type="hidden" name="id" value="<?= (int) $fornecedor['id'] ?>">

        <label>Empresa:</label><br>
        <input type="text" name="empresa" maxlength="50" value="<?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>

        <label>CNPJ (apenas números):</label><br>
        <input type="text" name="cnpj" maxlength="14" value="<?= htmlspecialchars($fornecedor['cnpj'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars((string) $fornecedor['email'], ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" maxlength="14" value="<?= htmlspecialchars((string) $fornecedor['telefone'], ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" value="<?= htmlspecialchars((string) $fornecedor['endereco'], ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <div class="form-footer">
        <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=fornecedores">Cancelar e voltar</a>
    </div>
</body>
</html>
