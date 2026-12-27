
<?php
$rotaAtual = $_GET['rota'] ?? 'painel';
$secao = $rotaAtual === 'produtos/estoque-baixo' ? 'alertas' : explode('/', $rotaAtual, 2)[0];
?>

<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<aside class="sidebar">
    <a class="sidebar-brand" href="<?= BASE_URL ?>/?rota=painel">
        <span class="sidebar-brand-icon">S</span>
        <span>StockControl</span>
    </a>

    <nav class="sidebar-nav" aria-label="Navegação principal">

        <a
            href="<?= BASE_URL ?>/?rota=painel"
            class="<?= $rotaAtual === 'painel' ? 'active' : '' ?>"
            <?= $rotaAtual === 'painel' ? 'aria-current="page"' : '' ?>
        >
            Painel
        </a>

        <a
            href="<?= BASE_URL ?>/?rota=produtos"
            class="<?= $secao === 'produtos' ? 'active' : '' ?>"
            <?= $secao === 'produtos' ? 'aria-current="' . ($rotaAtual === 'produtos' ? 'page' : 'location') . '"' : '' ?>
        >
            Produtos
        </a>

        <a
            href="<?= BASE_URL ?>/?rota=categorias"
            class="<?= $secao === 'categorias' ? 'active' : '' ?>"
            <?= $secao === 'categorias' ? 'aria-current="' . ($rotaAtual === 'categorias' ? 'page' : 'location') . '"' : '' ?>
        >
            Categorias
        </a>

        <a
            href="<?= BASE_URL ?>/?rota=fornecedores"
            class="<?= $secao === 'fornecedores' ? 'active' : '' ?>"
            <?= $secao === 'fornecedores' ? 'aria-current="' . ($rotaAtual === 'fornecedores' ? 'page' : 'location') . '"' : '' ?>
        >
            Fornecedores
        </a>

        <a
            href="<?= BASE_URL ?>/?rota=movimentacoes"
            class="<?= $secao === 'movimentacoes' ? 'active' : '' ?>"
            <?= $secao === 'movimentacoes' ? 'aria-current="' . ($rotaAtual === 'movimentacoes' ? 'page' : 'location') . '"' : '' ?>
        >
            Movimentações
        </a>

        <a href="<?= BASE_URL ?>/?rota=relatorios"
           class="<?= $secao === 'relatorios' ? 'active' : '' ?>"
           <?= $secao === 'relatorios' ? 'aria-current="page"' : '' ?>>
            Relatórios
        </a>

        <a href="<?= BASE_URL ?>/?rota=produtos/estoque-baixo"
           class="<?= $secao === 'alertas' ? 'active' : '' ?>"
           <?= $secao === 'alertas' ? 'aria-current="page"' : '' ?>>
            Alertas
        </a>

        <?php if (ehAdmin()): ?>
            <a
                href="<?= BASE_URL ?>/?rota=usuarios"
                class="<?= $rotaAtual === 'usuarios' ? 'active' : '' ?>"
                <?= $rotaAtual === 'usuarios' ? 'aria-current="page"' : '' ?>
            >
                Usuários
            </a>
        <?php endif; ?>

    </nav>

    <div class="sidebar-footer">
        <form
            class="form-inline"
            action="<?= BASE_URL ?>/?rota=logout"
            method="post"
        >
            <?= csrfInput() ?>

            <button type="submit" class="sair">
                Sair
            </button>
        </form>
    </div>
</aside>

