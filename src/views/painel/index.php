<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css?v=painel2">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <main id="conteudo" tabindex="-1" class="dashboard-page">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">VISÃO GERAL</span>
                <h1>Painel Administrativo</h1>

                <p class="dashboard-welcome">
                    <span>Olá, <strong><?= htmlspecialchars($_SESSION['User']['nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?></strong>!</span>
                    <span class="badge-perfil badge-perfil-<?= htmlspecialchars($_SESSION['User']['perfil'] ?? 'usuario', ENT_QUOTES, 'UTF-8') ?>">
                        <?= ($_SESSION['User']['perfil'] ?? '') === 'admin' ? 'Administrador' : 'Usuário' ?>
                    </span>
                </p>
            </div>

            <div class="dashboard-actions">
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=movimentacoes/novo">
                    <span aria-hidden="true">＋</span> Nova movimentação
                </a>
                <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=produtos/novo">
                    <span aria-hidden="true">＋</span> Novo produto
                </a>
            </div>
        </header>

        <section class="stats-grid dashboard-stats" aria-label="Indicadores do estoque">
            <a class="stat-card" href="<?= BASE_URL ?>/?rota=produtos">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8 12 3 3 8l9 5 9-5Z"></path>
                        <path d="M3 8v8l9 5 9-5V8"></path>
                        <path d="M12 13v8"></path>
                    </svg>
                </span>
                <span class="stat-info">
                    <span class="stat-number"><?= (int)($totais['produtos'] ?? 0) ?></span>
                    <span class="stat-label">Produtos cadastrados</span>
                </span>
                <span class="stat-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a class="stat-card" href="<?= BASE_URL ?>/?rota=categorias">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7h5l2 2h11v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"></path>
                    </svg>
                </span>
                <span class="stat-info">
                    <span class="stat-number"><?= (int)($totais['categorias'] ?? 0) ?></span>
                    <span class="stat-label">Categorias</span>
                </span>
                <span class="stat-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a class="stat-card" href="<?= BASE_URL ?>/?rota=fornecedores">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="7" width="14" height="10" rx="1"></rect>
                        <path d="M15 10h4l3 3v4h-7z"></path>
                        <circle cx="6" cy="19" r="2"></circle>
                        <circle cx="17.5" cy="19" r="2"></circle>
                    </svg>
                </span>
                <span class="stat-info">
                    <span class="stat-number"><?= (int)($totais['fornecedores'] ?? 0) ?></span>
                    <span class="stat-label">Fornecedores</span>
                </span>
                <span class="stat-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a class="stat-card <?= (int)($totais['estoque_baixo'] ?? 0) > 0 ? 'stat-card-alerta' : '' ?>"
               href="<?= BASE_URL ?>/?rota=produtos/estoque-baixo">
                <span class="stat-icon stat-icon-alerta" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 2 20h20L12 3Z"></path>
                        <path d="M12 10v4"></path>
                        <path d="M12 17h.01"></path>
                    </svg>
                </span>
                <span class="stat-info">
                    <span class="stat-number"><?= (int)($totais['estoque_baixo'] ?? 0) ?></span>
                    <span class="stat-label">Itens com estoque baixo</span>
                </span>
                <span class="stat-card-arrow" aria-hidden="true">↗</span>
            </a>
        </section>

        <section class="dashboard-panels" aria-label="Resumo do estoque">
            <section class="painel-card dashboard-panel">
                <div class="painel-card-header">
                    <div>
                        <span class="dashboard-panel-kicker">ATENÇÃO</span>
                        <h2>Alertas de estoque baixo</h2>
                    </div>
                    <a href="<?= BASE_URL ?>/?rota=produtos/estoque-baixo">Ver alertas <span aria-hidden="true">→</span></a>
                </div>

                <?php if (empty($estoqueBaixoTop)): ?>
                    <p class="painel-vazio dashboard-empty">
                        <span class="dashboard-empty-icon" aria-hidden="true">✓</span>
                        Nenhum alerta de estoque no momento.
                    </p>
                <?php else: ?>
                    <ul class="lista-estoque-baixo dashboard-stock-list">
                        <?php foreach ($estoqueBaixoTop as $produto): ?>
                            <?php
                                $qtd = (int)$produto['qtd'];
                                $minimo = (int)$produto['estoque_minimo'];
                                $estado = $qtd === 0 ? 'Esgotado' : ($qtd < $minimo ? 'Abaixo do mínimo' : 'No mínimo');
                            ?>
                            <li>
                                <div class="stock-info">
                                    <a href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= (int)$produto['id'] ?>">
                                        <?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <small>Em estoque: <strong><?= $qtd ?></strong> · Mínimo: <?= $minimo ?></small>
                                </div>
                                <span class="stock-status <?= $qtd === 0 ? 'stock-empty' : '' ?>"><?= $estado ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="painel-card dashboard-panel">
                <div class="painel-card-header">
                    <div>
                        <span class="dashboard-panel-kicker">ATIVIDADE</span>
                        <h2>Últimas movimentações</h2>
                    </div>
                    <a href="<?= BASE_URL ?>/?rota=movimentacoes">Ver histórico <span aria-hidden="true">→</span></a>
                </div>

                <?php if (empty($movimentacoesRecentes)): ?>
                    <p class="painel-vazio dashboard-empty">
                        Nenhuma movimentação registrada ainda.
                    </p>
                <?php else: ?>
                    <ul class="lista-movimentacoes dashboard-movement-list">
                        <?php foreach ($movimentacoesRecentes as $mov): ?>
                            <li>
                                <span class="badge <?= $mov['tipo'] === 'entrada' ? 'badge-entrada' : 'badge-saida' ?>">
                                    <?= $mov['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                                </span>
                                <div class="mov-info">
                                    <span class="mov-produto"><?= htmlspecialchars($mov['produto_nome'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <small>
                                        <?php $data = new DateTimeImmutable($mov['data_hora']); ?>
                                        <time datetime="<?= $data->format('Y-m-d\TH:i:s') ?>"><?= $data->format('d/m/Y H:i') ?></time>
                                        · <?= htmlspecialchars($mov['usuario_nome'], ENT_QUOTES, 'UTF-8') ?>
                                    </small>
                                </div>
                                <strong class="mov-qtd">
                                    <?= $mov['tipo'] === 'entrada' ? '+' : '-' ?><?= (int)$mov['qtd'] ?>
                                </strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </section>
    </main>
</body>
</html>
