<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movimentações - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/listagem.css">
    <script defer src="<?= BASE_URL ?>/js/gestao.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/gestao.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem gestao movimentacoes">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Movimentações</h1>
                <p class="dashboard-welcome"><?= count($movimentacoes) === 1 ? '1 movimentação registrada' : count($movimentacoes).' movimentações registradas' ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=movimentacoes/novo"><span aria-hidden="true">＋</span> Nova movimentação</a>
            </div>
        </header>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registrado'): ?>
        <div role="status" class="alerta alerta-sucesso">Movimentação registrada com sucesso!</div>
    <?php endif; ?>

    <?php if (empty($movimentacoes)): ?>
        <p class="lista-vazia">Nenhum registro disponível. Use “Nova movimentação” para começar.</p>
    <?php else: ?>
        <section class="lista-card " aria-label="Movimentações">
            <div class="filtros" hidden>
                <label>Buscar em movimentações
                    <span class="busca">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                        </svg>
                        <input type="search" id="busca" placeholder="Produto, responsável ou data">
                    </span>
                </label>
                <label>Tipo
                    <select id="filtro">
                        <option value="">Todos os tipos</option>
                        <option value="entrada">Entrada</option><option value="saida">Saída</option>
                    </select>
                </label>
                <button type="button" id="limpar">Limpar filtros</button>
            </div>
            <p id="resultado" role="status" hidden></p>
            <table aria-label="Movimentações">

            <thead><tr>
                <th scope="col">Data/Hora</th>
                <th scope="col">Produto</th>
                <th scope="col">Tipo</th>
                <th scope="col">Quantidade</th>
                <th scope="col">Usuário</th>
            </tr></thead>
            <tbody>
            <?php foreach ($movimentacoes as $mov): ?>
                <tr data-filtro="<?= $mov['tipo'] === 'entrada' ? 'entrada' : 'saida' ?>">
                    <td data-label="Data/Hora"><?= (new DateTimeImmutable($mov['data_hora']))->format('d/m/Y H:i:s') ?></td>
                    <td data-label="Produto"><?= htmlspecialchars($mov['produto_nome']) ?></td>
                    <td data-label="Tipo">
                        <span class="tipo <?= $mov['tipo'] === 'entrada' ? 'badge-entrada' : 'badge-saida' ?>">
                            <?= $mov['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                        </span>
                    </td>
                    <td data-label="Quantidade"><?= htmlspecialchars($mov['qtd']) ?></td>
                    <td data-label="Usuário"><?= htmlspecialchars($mov['usuario_nome']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            </table>
        </section>
    <?php endif; ?>
    </main>
</body>
</html>
