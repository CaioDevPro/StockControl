<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fornecedores - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/listagem.css">
    <script defer src="<?= BASE_URL ?>/js/gestao.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/gestao.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem gestao fornecedores">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ESTOQUE</span>
                <h1>Fornecedores</h1>
                <p class="dashboard-welcome"><?= count($fornecedores) === 1 ? '1 fornecedor cadastrado' : count($fornecedores).' fornecedores cadastrados' ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="botao-acao" href="<?= BASE_URL ?>/?rota=fornecedores/novo"><span aria-hidden="true">＋</span> Novo fornecedor</a>
            </div>
        </header>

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
        <div role="status" class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($fornecedores)): ?>
        <p class="lista-vazia">Nenhum registro disponível. Use “Novo fornecedor” para começar.</p>
    <?php else: ?>
        <section class="lista-card sem-filtro" aria-label="Fornecedores">
            <div class="filtros" hidden>
                <label>Buscar em fornecedores
                    <span class="busca">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                        </svg>
                        <input type="search" id="busca" placeholder="Empresa, CNPJ, e-mail ou telefone">
                    </span>
                </label>
                <button type="button" id="limpar">Limpar busca</button>
            </div>
            <p id="resultado" role="status" hidden></p>
            <table aria-label="Fornecedores">

            <thead><tr>
                <th scope="col">ID</th>
                <th scope="col">Empresa</th>
                <th scope="col">CNPJ</th>
                <th scope="col">E-mail</th>
                <th scope="col">Telefone</th>
                <th scope="col">Ações</th>
            </tr></thead>
            <tbody>
            <?php foreach ($fornecedores as $fornecedor): ?>
                <tr>
                    <td data-label="ID"><?= (int) $fornecedor['id'] ?></td>
                    <td data-label="Empresa"><?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-label="CNPJ"><?= htmlspecialchars(preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/', '$1.$2.$3/$4-$5', $fornecedor['cnpj']), ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-label="E-mail"><?= htmlspecialchars((string) $fornecedor['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-label="Telefone"><?= htmlspecialchars((string) $fornecedor['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="acoes">
                        <span class="acoes-lista">
                            <a  href="<?= BASE_URL ?>/?rota=fornecedores/editar&id=<?= (int) $fornecedor['id'] ?>">Editar</a>

                            <?php if (ehAdmin()): ?>
                                <form class="form-inline" action="<?= BASE_URL ?>/?rota=fornecedores/deletar" method="post"
                                      data-nome="<?= htmlspecialchars($fornecedor['empresa'], ENT_QUOTES, 'UTF-8') ?>"
                                  onsubmit="return confirm('Excluir o fornecedor “' + this.dataset.nome + '”? Esta ação não pode ser desfeita.')">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $fornecedor['id'] ?>">
                                    <button type="submit" >Excluir</button>
                                </form>
                            <?php endif; ?>
                        </span>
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
