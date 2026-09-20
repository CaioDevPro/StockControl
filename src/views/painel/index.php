<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Painel Administrativo</h1>
            <p class="painel-boas-vindas">
                Olá, <strong><?= htmlspecialchars($_SESSION['User']['nome']) ?></strong>!
                <span class="badge-perfil badge-perfil-<?= htmlspecialchars($_SESSION['User']['perfil']) ?>">
                    <?= $_SESSION['User']['perfil'] === 'admin' ? 'Administrador' : 'Usuário' ?>
                </span>
            </p>
        </div>
        <div class="painel-acoes-rapidas">
            <a class="botao-acao" href="<?= BASE_URL ?>/?rota=movimentacoes/novo">+ Nova movimentação</a>
            <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=produtos/novo">+ Novo produto</a>
        </div>
    </div>

    <div class="stats-grid">
        <a class="stat-card" href="<?= BASE_URL ?>/?rota=produtos">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8 12 3 3 8l9 5 9-5Z"></path>
                    <path d="M3 8v8l9 5 9-5V8"></path>
                    <path d="M12 13v8"></path>
                </svg>
            </span>
            <span class="stat-info">
                <span class="stat-number"><?= $totais['produtos'] ?></span>
                <span class="stat-label">Produtos</span>
            </span>
        </a>

        <a class="stat-card" href="<?= BASE_URL ?>/?rota=categorias">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h5l2 2h11v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"></path>
                </svg>
            </span>
            <span class="stat-info">
                <span class="stat-number"><?= $totais['categorias'] ?></span>
                <span class="stat-label">Categorias</span>
            </span>
        </a>

        <a class="stat-card" href="<?= BASE_URL ?>/?rota=fornecedores">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="7" width="14" height="10" rx="1"></rect>
                    <path d="M15 10h4l3 3v4h-7z"></path>
                    <circle cx="6" cy="19" r="2"></circle>
                    <circle cx="17.5" cy="19" r="2"></circle>
                </svg>
            </span>
            <span class="stat-info">
                <span class="stat-number"><?= $totais['fornecedores'] ?></span>
                <span class="stat-label">Fornecedores</span>
            </span>
        </a>

        <a class="stat-card <?= $totais['estoque_baixo'] > 0 ? 'stat-card-alerta' : '' ?>" href="<?= BASE_URL ?>/?rota=produtos/estoque-baixo">
            <span class="stat-icon stat-icon-alerta">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 2 20h20L12 3Z"></path>
                    <path d="M12 10v4"></path>
                    <path d="M12 17h.01"></path>
                </svg>
            </span>
            <span class="stat-info">
                <span class="stat-number"><?= $totais['estoque_baixo'] ?></span>
                <span class="stat-label">Estoque baixo</span>
            </span>
        </a>
    </div>

    <div class="painel-columns">
        <section class="painel-card">
            <div class="painel-card-header">
                <h2>Alertas de estoque baixo</h2>
                <?php if ($totais['estoque_baixo'] > 5): ?>
                    <a href="<?= BASE_URL ?>/?rota=produtos/estoque-baixo">Ver todos (<?= $totais['estoque_baixo'] ?>)</a>
                <?php endif; ?>
            </div>

            <?php if (empty($estoqueBaixoTop)): ?>
                <p class="painel-vazio">✔ Nenhum produto abaixo do estoque mínimo no momento.</p>
            <?php else: ?>
                <ul class="lista-estoque-baixo">
                    <?php foreach ($estoqueBaixoTop as $produto): ?>
                        <li>
                            <a href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= $produto['id'] ?>">
                                <?= htmlspecialchars($produto['descricao']) ?>
                            </a>
                            <span class="badge badge-baixo">
                                Qtd: <?= (int)$produto['qtd'] ?> / Mín: <?= (int)$produto['estoque_minimo'] ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="painel-card">
            <div class="painel-card-header">
                <h2>Últimas movimentações</h2>
                <a href="<?= BASE_URL ?>/?rota=movimentacoes">Ver todas</a>
            </div>

            <?php if (empty($movimentacoesRecentes)): ?>
                <p class="painel-vazio">Nenhuma movimentação registrada ainda.</p>
            <?php else: ?>
                <ul class="lista-movimentacoes">
                    <?php foreach ($movimentacoesRecentes as $mov): ?>
                        <li>
                            <span class="badge <?= $mov['tipo'] === 'entrada' ? 'badge-entrada' : 'badge-saida' ?>">
                                <?= $mov['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                            </span>
                            <span class="mov-produto"><?= htmlspecialchars($mov['produto_nome']) ?></span>
                            <span class="mov-qtd"><?= $mov['tipo'] === 'entrada' ? '+' : '-' ?><?= (int)$mov['qtd'] ?></span>
                            <span class="mov-usuario"><?= htmlspecialchars($mov['usuario_nome']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <?php if (($_SESSION['User']['perfil'] ?? '') === 'admin'): ?>
        <div class="painel-links-admin">
            <a href="<?= BASE_URL ?>/?rota=usuarios">Gerenciar Usuários</a>
        </div>
    <?php endif; ?>
</body>
</html>
