<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alertas de estoque - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/listagem.css">
    <script defer src="<?= BASE_URL ?>/js/produtos.js"></script>
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Alertas de estoque</h1>
                <p class="dashboard-welcome"><?= count($produtos) === 1 ? '1 produto em alerta' : count($produtos).' produtos em alerta' ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=produtos">Ver produtos</a>
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=movimentacoes/novo">Nova movimentação</a>
            </div>
        </header>
        <p class="dashboard-welcome" style="margin-bottom: 18px">Produtos com mínimo configurado e saldo igual ou inferior a esse limite.</p>


    <?php if (empty($produtos)): ?>
        <p class="lista-vazia">Nenhum produto com alerta de estoque no momento.</p>
    <?php else: ?>
        <section class="lista-card" aria-label="Produtos em alerta">
            <div class="filtros" hidden>
                <label>Buscar produto
                    <span class="busca">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                        </svg>
                        <input type="search" id="busca" placeholder="Nome ou ID do produto">
                    </span>
                </label>
                <label>Situação do estoque
                    <select id="situacao">
                        <option value="">Todas as situações</option>
                        <option>No mínimo</option>
                        <option>Abaixo do mínimo</option>
                        <option>Esgotado</option>
                    </select>
                </label>
                <button type="button" id="limpar">Limpar filtros</button>
            </div>
            <p id="resultado" role="status" hidden></p>
            <table aria-label="Lista de produtos">
                <thead><tr>
                    <?php foreach (['ID','Produto','Quantidade','Mínimo','Situação','Ações'] as $titulo): ?>
                        <th scope="col"><?= $titulo ?></th>
                    <?php endforeach; ?>
                </tr></thead>
                <tbody>
                <?php foreach ($produtos as $produto):
                    $id = (int)$produto['id'];
                    $nome = htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8');
                    $qtd = (int)$produto['qtd'];
                    $min = (int)$produto['estoque_minimo'];
                    if ($qtd === 0) {
                        $estado = 'Esgotado';
                    } elseif ($qtd < $min) {
                        $estado = 'Abaixo do mínimo';
                    } else {
                        $estado = $qtd === $min ? 'No mínimo' : 'Normal';
                    }
                ?>
                    <tr data-estado="<?= $estado ?>">
                        <td data-label="ID"><?= $id ?></td>
                        <td data-label="Produto"><strong><?= $nome ?></strong></td>
                        <td data-label="Quantidade"><?= $qtd ?></td>
                        <td data-label="Mínimo"><?= $min ?></td>
                        <td data-label="Situação"><span class="situacao"><?= $estado ?></span></td>
                        <td>
                            <div class="acoes-lista">
                                <a href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= $id ?>" aria-label="Editar <?= $nome ?>">Editar</a>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>
    </main>
</body>
</html>

