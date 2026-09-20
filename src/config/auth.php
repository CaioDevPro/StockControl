<?php
/**
 * Autenticação, autorização e proteção CSRF.
 *
 * Este arquivo é carregado pelo public/index.php antes de qualquer saída HTML.
 */

// ---------------------------------------------------------------
// 1. Endurecimento do cookie de sessão (precisa vir ANTES do start)
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // JavaScript não consegue ler o cookie
        'samesite' => 'Lax',  // barra o envio do cookie em requisições cross-site
        // 'secure' => true,  // habilite quando o site rodar em HTTPS
    ]);
    session_start();
}

// ---------------------------------------------------------------
// 2. Proteção CSRF
// ---------------------------------------------------------------

/** Devolve (criando se necessário) o token CSRF da sessão. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo hidden pronto para colar dentro de qualquer <form method="post">. */
function csrfInput(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

/** Aborta a requisição se o token enviado no POST não bater com o da sessão. */
function exigirCsrf(): void
{
    $enviado = $_POST['csrf_token'] ?? '';

    if (!is_string($enviado) || !hash_equals(csrfToken(), $enviado)) {
        http_response_code(400);
        echo '<h1>400 - Requisição inválida</h1>';
        echo '<p>O token de segurança expirou ou não confere. Volte, recarregue a página e tente de novo.</p>';
        echo "<p><a href='" . BASE_URL . "/?rota=painel'>Voltar ao painel</a></p>";
        exit;
    }
}

/** Garante que a action só aceita POST. */
function exigirPost(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        echo '<h1>405 - Método não permitido</h1>';
        echo '<p>Esta operação só pode ser feita por envio de formulário.</p>';
        exit;
    }
}

/** Atalho: exige POST e valida o token CSRF. Use em toda action que altera dados. */
function exigirPostSeguro(): void
{
    exigirPost();
    exigirCsrf();
}

// ---------------------------------------------------------------
// 3. Sessão do usuário
// ---------------------------------------------------------------

/** Limpa completamente a sessão (array, cookie e arquivo do servidor). */
function encerrarSessao(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'],
            $p['secure'],
            $p['httponly']
        );
    }

    session_destroy();
}

/**
 * Exige um usuário logado.
 *
 * Importante: o perfil é RELIDO do banco a cada requisição. Assim, se um admin
 * rebaixar ou excluir a conta, a mudança vale imediatamente — a sessão antiga
 * não continua valendo como administrador.
 */
function exigirLogin(): void
{
    if (!isset($_SESSION['User']['id'])) {
        header('Location: ' . BASE_URL . '/?rota=login&erro=1');
        exit;
    }

    $stmt = Database::getConexao()->prepare(
        'SELECT id, nome, email, perfil FROM usuarios WHERE id = :id'
    );
    $stmt->execute([':id' => (int) $_SESSION['User']['id']]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        // A conta foi excluída enquanto a sessão estava aberta.
        encerrarSessao();
        header('Location: ' . BASE_URL . '/?rota=login&erro=1');
        exit;
    }

    // Reescreve a sessão com os dados atuais do banco.
    $_SESSION['User'] = [
        'id'     => (int) $usuario['id'],
        'nome'   => $usuario['nome'],
        'email'  => $usuario['email'],
        'perfil' => $usuario['perfil'],
    ];
}

/** Exige que o usuário logado seja administrador. */
function exigirAdmin(): void
{
    exigirLogin();

    if ($_SESSION['User']['perfil'] !== 'admin') {
        http_response_code(403);
        echo '<h1>403 - Acesso negado</h1>';
        echo '<p>Você não tem permissão para acessar esta página.</p>';
        echo "<p><a href='" . BASE_URL . "/?rota=produtos'>Voltar</a></p>";
        exit;
    }
}

/** true se há um admin logado. Serve para esconder botões na interface. */
function ehAdmin(): bool
{
    return ($_SESSION['User']['perfil'] ?? '') === 'admin';
}
