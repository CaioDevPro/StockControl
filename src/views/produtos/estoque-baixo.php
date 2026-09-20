<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque Baixo - Stock Control</title>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Produtos com Estoque Baixo</h1>
            <p class="pagina-subtitulo"><?= count($produtos) ?> produto(s) abaixo do estoque mínimo</p>
        </div>
    </div>

    <?php if (empty($produtos)): ?>
        <p class="painel-vazio">✔ Nenhum produto com estoque baixo no momento.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Qtd atual</th>
                <th>Estoque mínimo</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($produtos as $produto): ?>
                <tr class="linha-alerta">
                    <td><?= htmlspecialchars($produto['id']) ?></td>
                    <td><?= htmlspecialchars($produto['descricao']) ?></td>
                    <td><?= htmlspecialchars($produto['qtd']) ?></td>
                    <td><?= htmlspecialchars($produto['estoque_minimo']) ?></td>
                    <td>
                        <span class="acoes-tabela">
                            <a class="acao-editar" href="<?= BASE_URL ?>/?rota=produtos/editar&id=<?= $produto['id'] ?>">Editar</a>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>