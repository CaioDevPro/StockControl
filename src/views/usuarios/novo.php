<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - StockControl</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/index_style.css?v=2">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/animation.css">
    <script defer src="<?= BASE_URL ?>/js/cadastro.js"></script>
</head>
<body class="login-page cadastro">

    <header class="login-header">
        <div class="login-brand">
            <span class="brand-icon">S</span>
            <span class="brand-name">StockControl</span>
        </div>
    </header>

    <main id="conteudo" tabindex="-1" class="login-main">

        <section class="login-intro">
            <span class="login-eyebrow">GESTÃO DE ESTOQUE</span>
            <h1>Crie sua conta</h1>
            <p>Preencha seus dados para acessar o StockControl</p>
        </section>

        <section class="login-card">
            <h2>Cadastro</h2>

            <?php if (isset($_GET['erro'])): ?>
                <p class="login-message login-error" role="alert">
                    <?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/?rota=usuarios/criar" method="post" class="login-form">
                <?= csrfInput() ?>

                <div class="form-group">
                    <label for="nome">Nome completo</label>
                    <input id="nome" name="nome" autocomplete="name" placeholder="Digite seu nome completo" required>
                </div>

                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input id="cpf" name="cpf" inputmode="numeric" maxlength="14" placeholder="000.000.000-00"
                           pattern="[0-9]{3}\.?[0-9]{3}\.?[0-9]{3}-?[0-9]{2}" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="Digite seu e-mail" required>
                </div>

                <?php foreach (['password' => 'Senha', 'confirmacao' => 'Confirme a senha'] as $campo => $rotulo): ?>
                    <div class="form-group">
                        <label for="<?= $campo ?>"><?= $rotulo ?></label>
                        <div class="senha-campo">
                            <input type="password" name="<?= $campo ?>" id="<?= $campo ?>" autocomplete="new-password"
                                   placeholder="<?= $campo === 'password' ? 'Crie uma senha' : 'Repita a senha' ?>"
                                   aria-describedby="<?= $campo ?>-ajuda" minlength="6" required>
                            <button type="button" hidden aria-controls="<?= $campo ?>"
                                    aria-label="Mostrar <?= $campo === 'password' ? 'senha' : 'confirmação da senha' ?>"
                                    aria-pressed="false">
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M2 12Q12 -4 22 12Q12 28 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                    <path class="risco" d="M3 3L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <?php if ($campo === 'password'): ?>
                            <small id="password-ajuda">Use pelo menos 6 caracteres.</small>
                        <?php else: ?>
                            <small id="confirmacao-ajuda" class="login-error" aria-live="polite"></small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" id="send-button">Criar conta</button>
            </form>

            <p class="login-register">
                Já tem uma conta?
                <a href="<?= BASE_URL ?>/?rota=login">Entrar</a>
            </p>
        </section>

    </main>

    <footer class="login-footer">
        Protótipo acadêmico • Projeto e Implementação de Sistemas para Web 3
    </footer>

</body>
</html>
