<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Produtos cadastrados</h1>
            <p class="pagina-subtitulo"><?= count($produtos) ?> produto(s) cadastrado(s)</p>
        </div>
        <div class="painel-acoes-rapidas">
            <a class="botao-acao" href="<?= BASE_URL ?>/?rota=produtos/novo">+ Novo produto</a>
        </div>
    </div>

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
        <div class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($produtos)): ?>
        <p class="painel-vazio">Nenhum produto cadastrado ainda.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Qtd</th>
                <th>Estoque mín.</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?= (int) $produto['id'] ?></td>
                    <td><?= htmlspecialchars($produto['descricao'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $produto['qtd'] ?></td>
                    <td><?= (int) $produto['estoque_minimo'] ?></td>
                    <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                    <td>
                        <span class="acoes-tabela">
                            <a class="acao-editar" href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= (int) $produto['id'] ?>">Editar</a>

                            <?php /* O botão de excluir só aparece para admin, que é quem a rota aceita. */ ?>
                            <?php if (ehAdmin()): ?>
                                <form class="form-inline" action="<?= BASE_URL ?>/?rota=produtos/deletar" method="post"
                                      onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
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
