<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar produto - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/formulario.css">
    <script defer src="<?= BASE_URL ?>/js/novo-produto.js?v=2"></script>
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page cadastro-item">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Editar produto</h1>
                <p class="dashboard-welcome">Atualize os dados, o estoque mínimo e o preço.</p>
            </div>
            <a class="voltar" href="<?= BASE_URL ?>/?rota=produtos">← Voltar para produtos</a>
        </header>
        <?php if (isset($_GET['erro'])): ?>
            <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($_GET['erro'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="form-cadastro" action="<?= BASE_URL ?>/?rota=produtos/atualizar" method="post">
            <?= csrfInput() ?>
            <input type="hidden" name="id" value="<?= (int)$produto['id'] ?>">
            <fieldset>
                <legend>Dados do produto</legend>
                <div class="campos">
                    <div class="campo inteiro">
                        <label for="descricao">Descrição <span>(obrigatório)</span></label>
                        <input id="descricao" name="descricao" value="<?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?>" maxlength="255" required placeholder="Ex.: Mouse sem fio">
                    </div>
                    <div class="campo">
                        <label for="id_categoria">Categoria</label>
                        <select id="id_categoria" name="id_categoria">
                            <option value="">Sem categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= (int)$categoria['id'] ?>" <?= (int)$produto['id_categoria'] === (int)$categoria['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="id_fornecedor">Fornecedor</label>
                        <select id="id_fornecedor" name="id_fornecedor">
                            <option value="">Sem fornecedor</option>
                            <?php foreach ($fornecedores as $fornecedor): ?>
                                <option value="<?= (int)$fornecedor['id'] ?>" <?= (int)$produto['id_fornecedor'] === (int)$fornecedor['id'] ? 'selected' : '' ?>><?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Estoque e preço</legend>
                <div class="campos valores">
                    <div class="campo">
                        <label for="qtd">Estoque atual</label>
                        <input id="qtd" readonly value="<?= (int)$produto['qtd'] ?>" aria-describedby="qtd-info">
                        <small id="qtd-info">Para alterar, registre uma <a href="<?= BASE_URL ?>/?rota=movimentacoes/novo">movimentação</a>.</small>
                    </div>
                    <div class="campo">
                        <label for="estoque_minimo">Estoque mínimo</label>
                        <input id="estoque_minimo" name="estoque_minimo" type="number" min="0" max="2147483647" value="<?= (int)$produto['estoque_minimo'] ?>" inputmode="numeric" aria-describedby="min-info">
                        <small id="min-info">Use 0 para desativar o alerta.</small>
                    </div>
                    <div class="campo">
                        <label for="preco">Preço unitário (R$)</label>
                        <input id="preco" name="preco" type="number" min="0" max="9999999999.99" step="0.01" value="<?= htmlspecialchars((string)$produto['preco'], ENT_QUOTES, 'UTF-8') ?>" inputmode="decimal" aria-describedby="preco-info">
                        <small id="preco-info">Ex.: 49,90</small>
                    </div>
                </div>
                <p id="aviso-estoque" role="status"></p>
            </fieldset>
            <div class="form-acoes">
                <a href="<?= BASE_URL ?>/?rota=produtos">Cancelar</a>
                <button type="submit">Salvar alterações</button>
            </div>
        </form>
    </main>
</body>
</html>

