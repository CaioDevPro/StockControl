<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <div class="pagina-auth">
        <div class="pagina-auth-card">
            <h1>Criar Conta</h1>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alerta alerta-erro"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/?rota=usuarios/criar" method="post">
                <?= csrfInput() ?>

                <label>Nome:</label><br>
                <input type="text" name="nome" required><br><br>

                <label>CPF (apenas números):</label><br>
                <input type="text" name="cpf" maxlength="11" placeholder="12345678900" required><br><br>

                <label>E-mail:</label><br>
                <input type="email" name="email" required><br><br>

                <label>Senha:</label><br>
                <input type="password" name="password" minlength="6" required><br><br>

                <button type="submit">Criar conta</button>
            </form>

            <div class="form-footer">
                <a href="<?= BASE_URL ?>/?rota=login">Já tenho conta, voltar ao login</a>
            </div>
        </div>
    </div>
</body>
</html>
