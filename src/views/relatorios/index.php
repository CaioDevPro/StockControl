<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Relatórios - StockControl</title>
    <?php foreach (['base','app','listagem','relatorios'] as $folha): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/<?= $folha ?>.css">
    <?php endforeach; ?>
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem relatorio">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Relatórios</h1>
                <p class="dashboard-welcome">Entradas e saídas por produto</p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao botao-acao-secundario" href="<?= BASE_URL ?>/?rota=movimentacoes">Ver histórico</a>
                <?php if ($linhas): ?>
                    <button type="button" onclick="window.print()">Imprimir / Salvar PDF</button>
                <?php endif; ?>
            </div>
        </header>
        <form class="filtros periodo" action="<?= BASE_URL ?>/" method="get">
            <input type="hidden" name="rota" value="relatorios">
            <label>Data inicial<input type="date" name="inicio" value="<?= $inicio ?>"></label>
            <label>Data final<input type="date" name="fim" value="<?= $fim ?>"></label>
            <button type="submit">Aplicar período</button>
            <a href="<?= BASE_URL ?>/?rota=relatorios">Limpar</a>
        </form>
        <?php if ($erro): ?>
            <p class="alerta alerta-erro" role="alert"><?= $erro ?></p>
        <?php else: ?>
            <p class="intervalo">
                <?= $inicio ? 'De ' . (new DateTimeImmutable($inicio))->format('d/m/Y') : 'Desde o primeiro registro' ?>
                <?= $fim ? 'até ' . (new DateTimeImmutable($fim))->format('d/m/Y') : 'até o último registro' ?>
            </p>
            <?php if (!$linhas): ?>
                <p class="lista-vazia">Nenhuma movimentação registrada nesse período.</p>
            <?php else: ?>
                <dl class="resumo">
                    <?php foreach ($totais as $rotulo => $valor): ?>
                        <div><dt><?= $rotulo ?></dt><dd><?= number_format($valor, 0, ',', '.') ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <section class="lista-card" aria-label="Movimentações por produto">
                    <table>
                        <thead><tr>
                            <?php foreach (['ID','Produto','Entradas','Saídas','Variação'] as $coluna): ?>
                                <th scope="col"><?= $coluna ?></th>
                            <?php endforeach; ?>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($linhas as $item):
                            $delta = $item['entradas'] - $item['saidas'];
                        ?>
                            <tr>
                                <td data-label="ID"><?= (int)$item['id'] ?></td>
                                <td data-label="Produto"><strong><?= htmlspecialchars($item['descricao'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Entradas"><?= number_format($item['entradas'], 0, ',', '.') ?></td>
                                <td data-label="Saídas"><?= number_format($item['saidas'], 0, ',', '.') ?></td>
                                <td data-label="Variação"><?= ($delta > 0 ? '+' : '') . number_format($delta, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>
                <p class="intervalo">A variação mostra as entradas menos as saídas no período. O estoque inicial não entra nesse cálculo.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
