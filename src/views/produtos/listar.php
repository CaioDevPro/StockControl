<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produtos - StockControl</title>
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
                <h1>Produtos</h1>
                <p class="dashboard-welcome"><?= count($produtos) === 1 ? '1 produto cadastrado' : count($produtos).' produtos cadastrados' ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=produtos/novo"><span aria-hidden="true">＋</span> Novo produto</a>
            </div>
        </header>

    <?php
    $mensagens = [
        'criado'         => 'Produto cadastrado com sucesso!',
        'atualizado'     => 'Produto atualizado com sucesso!',
        'excluido'       => 'Produto excluído com sucesso!',
        'nao_encontrado' => 'Produto não encontrado.',
        'em_uso'         => 'Este produto não pode ser excluído porque já possui movimentações registradas.',
    ];
    $msg = $_GET['msg'] ?? null;
    ?>

    <?php if ($msg && isset($mensagens[$msg])): ?>
        <?php $tipoAlerta = in_array($msg, ['nao_encontrado', 'em_uso'], true) ? 'alerta-erro' : 'alerta-sucesso'; ?>
        <div role="status" class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($produtos)): ?>
        <p class="lista-vazia">Nenhum produto cadastrado. Use “Novo produto” para começar.</p>
    <?php else: ?>
        <section class="lista-card" aria-label="Produtos cadastrados">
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
                        <option>Normal</option>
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
                    <?php foreach (['ID','Produto','Quantidade','Mínimo','Preço','Situação','Ações'] as $titulo): ?>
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
                        <td data-label="Preço">R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></td>
                        <td data-label="Situação"><span class="situacao"><?= $estado ?></span></td>
                        <td>
                            <div class="acoes-lista">
                                <a href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= $id ?>" aria-label="Editar <?= $nome ?>">Editar</a>
                                <?php if (ehAdmin()): ?>
                                    <form class="form-inline" action="<?= BASE_URL ?>/?rota=produtos/deletar" method="post"
                                          data-nome="<?= $nome ?>" onsubmit="return confirm('Excluir o produto “' + this.dataset.nome + '”? Esta ação não pode ser desfeita.')">
                                        <?= csrfInput() ?>
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <button type="submit" aria-label="Excluir <?= $nome ?>">Excluir</button>
                                    </form>
                                <?php endif; ?>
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
