<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Fornecedores cadastrados</h1>
            <p class="pagina-subtitulo"><?= count($fornecedores) ?> fornecedor(es) cadastrado(s)</p>
        </div>
        <div class="painel-acoes-rapidas">
            <a class="botao-acao" href="<?= BASE_URL ?>/?rota=fornecedores/novo">+ Novo fornecedor</a>
        </div>
    </div>

    <?php
    $mensagens = [
        'criado'         => 'Fornecedor cadastrado com sucesso!',
        'atualizado'     => 'Fornecedor atualizado com sucesso!',
        'excluido'       => 'Fornecedor excluído com sucesso!',
        'nao_encontrado' => 'Fornecedor não encontrado.',
        'em_uso'         => 'Este fornecedor não pode ser excluído porque há produtos vinculados a ele.',
    ];
    $msg = $_GET['msg'] ?? null;
    ?>

    <?php if ($msg && isset($mensagens[$msg])): ?>
        <?php $tipoAlerta = in_array($msg, ['nao_encontrado', 'em_uso'], true) ? 'alerta-erro' : 'alerta-sucesso'; ?>
        <div class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($fornecedores)): ?>
        <p class="painel-vazio">Nenhum fornecedor cadastrado ainda.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Empresa</th>
                <th>CNPJ</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($fornecedores as $fornecedor): ?>
                <tr>
                    <td><?= (int) $fornecedor['id'] ?></td>
                    <td><?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($fornecedor['cnpj'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fornecedor['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fornecedor['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="acoes-tabela">
                            <a class="acao-editar" href="<?= BASE_URL ?>/?rota=fornecedores/editar&id=<?= (int) $fornecedor['id'] ?>">Editar</a>

                            <?php if (ehAdmin()): ?>
                                <form class="form-inline" action="<?= BASE_URL ?>/?rota=fornecedores/deletar" method="post"
                                      onsubmit="return confirm('Tem certeza que deseja excluir este fornecedor?');">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $fornecedor['id'] ?>">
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
