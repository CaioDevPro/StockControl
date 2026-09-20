<div class="topbar">
    <a class="brand" href="<?= BASE_URL ?>/?rota=painel">Stock Control</a>
    <nav>
        <a href="<?= BASE_URL ?>/?rota=painel">Painel</a>
        <a href="<?= BASE_URL ?>/?rota=produtos">Produtos</a>
        <a href="<?= BASE_URL ?>/?rota=categorias">Categorias</a>
        <a href="<?= BASE_URL ?>/?rota=fornecedores">Fornecedores</a>
        <a href="<?= BASE_URL ?>/?rota=movimentacoes">Movimentações</a>
        <?php if (ehAdmin()): ?>
            <a href="<?= BASE_URL ?>/?rota=usuarios">Usuários</a>
        <?php endif; ?>

        <!-- Sair agora é POST com token: ninguém consegue te deslogar por link externo -->
        <form class="form-inline" action="<?= BASE_URL ?>/?rota=logout" method="post">
            <?= csrfInput() ?>
            <button type="submit" class="sair">Sair</button>
        </form>
    </nav>
</div>
