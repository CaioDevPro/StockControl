<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Categorias cadastradas</h1>
            <p class="pagina-subtitulo"><?= count($categorias) ?> categoria(s) cadastrada(s)</p>
        </div>
        <div class="painel-acoes-rapidas">
            <a class="botao-acao" href="<?= BASE_URL ?>/?rota=categorias/novo">+ Nova categoria</a>
        </div>
    </div>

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
        <div class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($categorias)): ?>
        <p class="painel-vazio">Nenhuma categoria cadastrada ainda.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= (int) $categoria['id'] ?></td>
                    <td><?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="acoes-tabela">
                            <a class="acao-editar" href="<?= BASE_URL ?>/?rota=categorias/editar&id=<?= (int) $categoria['id'] ?>">Editar</a>

                            <?php if (ehAdmin()): ?>
                                <form class="form-inline" action="<?= BASE_URL ?>/?rota=categorias/deletar" method="post"
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">
                                    <button type="submit" class="acao-excluir">Excluir</button>
                                </form>
                            <?php endif; ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
