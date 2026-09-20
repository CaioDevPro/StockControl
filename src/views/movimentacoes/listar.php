<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimentações - Stock Control</title>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Histórico de Movimentações</h1>
            <p class="pagina-subtitulo"><?= count($movimentacoes) ?> movimentação(ões) registrada(s)</p>
        </div>
        <div class="painel-acoes-rapidas">
            <a class="botao-acao" href="<?= BASE_URL ?>/?rota=movimentacoes/novo">+ Nova movimentação</a>
        </div>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registrado'): ?>
        <div class="alerta alerta-sucesso">Movimentação registrada com sucesso!</div>
    <?php endif; ?>

    <?php if (empty($movimentacoes)): ?>
        <p class="painel-vazio">Nenhuma movimentação registrada ainda.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Data/Hora</th>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Usuário</th>
            </tr>
            <?php foreach ($movimentacoes as $mov): ?>
                <tr>
                    <td><?= htmlspecialchars($mov['data_hora']) ?></td>
                    <td><?= htmlspecialchars($mov['produto_nome']) ?></td>
                    <td>
                        <span class="badge <?= $mov['tipo'] === 'entrada' ? 'badge-entrada' : 'badge-saida' ?>">
                            <?= $mov['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($mov['qtd']) ?></td>
                    <td><?= htmlspecialchars($mov['usuario_nome']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>