
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StockControl</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/index_style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/animation.css">
</head>
<body class="login-page">

    <header class="login-header">
        <div class="login-brand">
            <span class="brand-icon">S</span>
            <span class="brand-name">StockControl</span>
        </div>
    </header>

    <main id="conteudo" tabindex="-1" class="login-main">

        <section class="login-intro">
            <span class="login-eyebrow">GESTÃO DE ESTOQUE</span>
            <h1>Acesso ao StockControl</h1>
            <p>Entre com suas credenciais para continuar</p>
        </section>

        <section class="login-card">
            <h2>Entrar</h2>

            <?php if (isset($_GET['erro'])): ?>
                <p class="login-message login-error" role="alert">
                    E-mail ou senha incorretos.
                </p>
            <?php endif; ?>

            <?php if (($_GET['msg'] ?? '') === 'cadastrado'): ?>
                <p class="login-message login-success" role="status">
                    Conta criada! Faça login para continuar.
                </p>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/?rota=login" method="post" class="login-form">
                <?= csrfInput() ?>

                <div class="form-group">
                    <label for="email-input">E-mail</label>
                    <input
                        type="email"
                        name="email"
                        id="email-input"
                        placeholder="Digite seu e-mail"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password-input">Senha</label>
                    <input
                        type="password"
                        name="password"
                        id="password-input"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" id="send-button">
                    Entrar
                </button>
            </form>

            <p class="login-register">
                Não tem uma conta?
                <a href="<?= BASE_URL ?>/?rota=usuarios/novo">Cadastre-se</a>
            </p>
        </section>

    </main>

    <footer class="login-footer">
        Protótipo acadêmico • Projeto e Implementação de Sistemas para Web 3
    </footer>

</body>
</html>
