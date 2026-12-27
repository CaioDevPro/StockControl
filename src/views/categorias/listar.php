<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categorias - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/listagem.css">
    <script defer src="<?= BASE_URL ?>/js/categorias.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/categorias.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Categorias</h1>
                <p class="dashboard-welcome"><?= count($categorias) === 1 ? '1 categoria cadastrada' : count($categorias).' categorias cadastradas' ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=categorias/novo"><span aria-hidden="true">＋</span> Nova categoria</a>
            </div>
        </header>

    <?php
    $mensagens = [
        'criado'         => 'Categoria cadastrada com sucesso!',
        'atualizado'     => 'Categoria atualizada com sucesso!',
        'excluido'       => 'Categoria excluída com sucesso!',
        'nao_encontrado' => 'Categoria não encontrada.',
        'em_uso'         => 'Esta categoria não pode ser excluída porque há produtos vinculados a ela.',
    ];
    $msg = $_GET['msg'] ?? null;
    ?>

    <?php if ($msg && isset($mensagens[$msg])): ?>
        <?php $tipoAlerta = in_array($msg, ['nao_encontrado', 'em_uso'], true) ? 'alerta-erro' : 'alerta-sucesso'; ?>
        <div role="status" class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (empty($categorias)): ?>
        <p class="lista-vazia">Nenhuma categoria cadastrada. Use “Nova categoria” para começar.</p>
    <?php else: ?>
        <section class="lista-card lista-categorias" aria-label="Categorias cadastradas">
            <div class="filtros" hidden>
                <label>Buscar categoria
                    <span class="busca">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                        </svg>
                        <input type="search" id="busca" placeholder="Nome ou ID da categoria">
                    </span>
                </label>
                <button type="button" id="limpar">Limpar busca</button>
            </div>
            <p id="resultado" role="status" hidden></p>
            <table aria-label="Lista de categorias">
                <thead><tr>
                    <th scope="col">ID</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Ações</th>
                </tr></thead>
                <tbody>
                <?php foreach ($categorias as $categoria):
                    $id = (int)$categoria['id'];
                    $nome = htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8');
                ?>
                    <tr>
                        <td data-label="ID"><?= $id ?></td>
                        <td data-label="Categoria"><strong><?= $nome ?></strong></td>
                        <td>
                            <div class="acoes-lista">
                                <a href="<?= BASE_URL ?>/?rota=categorias/editar&id=<?= $id ?>" aria-label="Editar <?= $nome ?>">Editar</a>
                                <?php if (ehAdmin()): ?>
                                    <form class="form-inline" action="<?= BASE_URL ?>/?rota=categorias/deletar" method="post"
                                          data-nome="<?= $nome ?>" onsubmit="return confirm('Excluir a categoria “' + this.dataset.nome + '”? Esta ação não pode ser desfeita.')">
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
