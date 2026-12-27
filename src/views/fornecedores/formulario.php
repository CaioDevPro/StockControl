<?php $titulo = $edicao ? 'Editar fornecedor' : 'Novo fornecedor'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo ?> - StockControl</title>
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
                <h1><?= $titulo ?></h1>
                <p class="dashboard-welcome">Informe a empresa e o CNPJ. Os dados de contato são opcionais.</p>
            </div>
            <a class="voltar" href="<?= BASE_URL ?>/?rota=fornecedores">← Voltar para fornecedores</a>
        </header>
        <?php if (isset($_GET['erro'])): ?>
            <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="form-cadastro" action="<?= BASE_URL ?>/?rota=fornecedores/<?= $edicao ? 'atualizar' : 'criar' ?>" method="post">
            <?= csrfInput() ?>
            <?php if ($edicao): ?>
                <input type="hidden" name="id" value="<?= (int)$fornecedor['id'] ?>">
            <?php endif; ?>
            <fieldset>
                <legend>Dados da empresa</legend>
                <div class="campos">
                    <div class="campo">
                        <label for="empresa">Empresa <span>(obrigatório)</span></label>
                        <input id="empresa" name="empresa" type="text" maxlength="50" placeholder="Nome da empresa" required
                               value="<?= htmlspecialchars((string)($fornecedor['empresa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="campo">
                        <label for="cnpj">CNPJ <span>(obrigatório)</span></label>
                        <input id="cnpj" name="cnpj" type="text" maxlength="14" placeholder="14 números" required inputmode="numeric" pattern="[0-9]{14}"
                               value="<?= htmlspecialchars((string)($fornecedor['cnpj'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Contato</legend>
                <div class="campos">
                    <div class="campo">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" maxlength="255" placeholder="contato@empresa.com"
                               value="<?= htmlspecialchars((string)($fornecedor['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="campo">
                        <label for="telefone">Telefone</label>
                        <input id="telefone" name="telefone" type="tel" maxlength="14" placeholder="DDD e número"
                               value="<?= htmlspecialchars((string)($fornecedor['telefone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="campo inteiro">
                        <label for="endereco">Endereço</label>
                        <input id="endereco" name="endereco" type="text" maxlength="512" placeholder="Rua, número, bairro e cidade"
                               value="<?= htmlspecialchars((string)($fornecedor['endereco'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </fieldset>
            <div class="form-acoes">
                <a href="<?= BASE_URL ?>/?rota=fornecedores">Cancelar</a>
                <button type="submit"><?= $edicao ? 'Salvar alterações' : 'Salvar fornecedor' ?></button>
            </div>
        </form>
    </main>
</body>
</html>
