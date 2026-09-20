<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Stock Control</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <div class="painel-header">
        <div>
            <h1>Usuários cadastrados</h1>
            <p class="pagina-subtitulo"><?= count($usuarios) ?> usuário(s) cadastrado(s)</p>
        </div>
    </div>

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
        <div class="alerta <?= $tipoAlerta ?>"><?= htmlspecialchars($mensagens[$msg], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Perfil</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= htmlspecialchars((string) $usuario['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <span class="badge-perfil badge-perfil-<?= htmlspecialchars($usuario['perfil'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= $usuario['perfil'] === 'admin' ? 'Administrador' : 'Usuário' ?>
                    </span>
                </td>
                <td>
                    <?php if ((int) $usuario['id'] === (int) $_SESSION['User']['id']): ?>
                        <span class="pagina-subtitulo">Você</span>
                    <?php else: ?>
                        <span class="acoes-tabela">
                            <?php $alvo = $usuario['perfil'] === 'admin' ? 'user' : 'admin'; ?>
                            <form class="form-inline" action="<?= BASE_URL ?>/?rota=usuarios/alterar-perfil" method="post"
                                  onsubmit="return confirm('Confirmar a alteração de perfil deste usuário?');">
                                <?= csrfInput() ?>
                                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                <input type="hidden" name="perfil" value="<?= $alvo ?>">
                                <button type="submit" class="acao-perfil">
                                    <?= $alvo === 'admin' ? 'Tornar Admin' : 'Tornar Usuário' ?>
                                </button>
                            </form>

                            <form class="form-inline" action="<?= BASE_URL ?>/?rota=usuarios/deletar" method="post"
                                  onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                <?= csrfInput() ?>
                                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                <button type="submit" class="acao-excluir">Excluir</button>
                            </form>
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
