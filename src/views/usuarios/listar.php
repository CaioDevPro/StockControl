<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários - StockControl</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/listagem.css">
    <script defer src="<?= BASE_URL ?>/js/gestao.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/gestao.css">
</head>
<body class="painel-page">
    <?php include __DIR__ . '/../partials/nav.php'; ?>
    <main id="conteudo" tabindex="-1" class="dashboard-page listagem gestao usuarios">
        <header class="dashboard-header">
            <div class="dashboard-heading">
                <span class="dashboard-eyebrow">GESTÃO DE ACESSO</span>
                <h1>Usuários</h1>
                <p class="dashboard-welcome"><?= count($usuarios) === 1 ? '1 usuário cadastrado' : count($usuarios).' usuários cadastrados' ?></p>
            </div>

        </header>

    <?php
    $mensagens = [
        'perfil_atualizado'        => 'Perfil atualizado com sucesso!',
        'excluido'                 => 'Usuário excluído com sucesso!',
        'nao_pode_alterar_proprio' => 'Você não pode alterar o próprio perfil.',
        'nao_pode_excluir_proprio' => 'Você não pode excluir a própria conta.',
        'erro_perfil'              => 'Perfil inválido.',
        'em_uso'                   => 'Este usuário não pode ser excluído porque já registrou movimentações.',
    ];
    $msg = $_GET['msg'] ?? null;
    ?>

    <?php if ($msg && isset($mensagens[$msg])): ?>
        <?php $tipoAlerta = in_array($msg, ['perfil_atualizado', 'excluido'], true) ? 'alerta-sucesso' : 'alerta-erro'; ?>
        <div role="status" class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($usuarios)): ?>
        <p class="lista-vazia">Nenhum registro disponível.</p>
    <?php else: ?>
        <section class="lista-card " aria-label="Usuários">
            <div class="filtros" hidden>
                <label>Buscar em usuários
                    <span class="busca">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                        </svg>
                        <input type="search" id="busca" placeholder="Nome ou e-mail">
                    </span>
                </label>
                <label>Perfil
                    <select id="filtro">
                        <option value="">Todos os perfis</option>
                        <option value="admin">Administrador</option><option value="user">Usuário</option>
                    </select>
                </label>
                <button type="button" id="limpar">Limpar filtros</button>
            </div>
            <p id="resultado" role="status" hidden></p>
            <table aria-label="Usuários">

        <thead><tr>
            <th scope="col">ID</th>
            <th scope="col">Nome</th>
            <th scope="col">E-mail</th>
            <th scope="col">Perfil</th>
            <th scope="col">Ações</th>
        </tr></thead>
            <tbody>
        <?php foreach ($usuarios as $usuario): ?>
            <tr data-filtro="<?= $usuario['perfil'] === 'admin' ? 'admin' : 'user' ?>">
                <td data-label="ID"><?= htmlspecialchars((string) $usuario['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td data-label="Nome"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                <td data-label="E-mail"><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td data-label="Perfil">
                    <span class="tipo">
                        <?= $usuario['perfil'] === 'admin' ? 'Administrador' : 'Usuário' ?>
                    </span>
                </td>
                <td class="acoes">
                    <?php if ((int) $usuario['id'] === (int) $_SESSION['User']['id']): ?>
                        <span class="propria">Você</span>
                    <?php else: ?>
                        <span class="acoes-lista">
                            <?php $alvo = $usuario['perfil'] === 'admin' ? 'user' : 'admin'; ?>
                            <form class="form-inline" action="<?= BASE_URL ?>/?rota=usuarios/alterar-perfil" method="post"
                                  data-nome="<?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>"
                                  onsubmit="return confirm('Alterar o perfil de “' + this.dataset.nome + '” para <?= $alvo === 'admin' ? 'administrador' : 'usuário' ?>?')">
                                <?= csrfInput() ?>
                                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                <input type="hidden" name="perfil" value="<?= $alvo ?>">
                                <button type="submit" class="acao-perfil">
                                    <?= $alvo === 'admin' ? 'Tornar admin' : 'Tornar Usuário' ?>
                                </button>
                            </form>

                            <form class="form-inline" action="<?= BASE_URL ?>/?rota=usuarios/deletar" method="post"
                                  data-nome="<?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>"
                                  onsubmit="return confirm('Excluir o usuário “' + this.dataset.nome + '”? Esta ação não pode ser desfeita.')">
                                <?= csrfInput() ?>
                                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                <button type="submit" >Excluir</button>
                            </form>
                        </span>
                    <?php endif; ?>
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
