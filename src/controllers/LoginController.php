<?php
class LoginController
{
    // Mostra o formulário de login
    public function index()
    {
        include __DIR__ . '/../views/login/index.php';
    }

    // Processa o formulário quando enviado (POST)
    public function login()
    {
        exigirPostSeguro();

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? ''); // mesmo tratamento usado no cadastro

        if ($email === '' || $password === '') {
            header('Location: ' . BASE_URL . '/?rota=login&erro=1');
            exit;
        }

        $user = new User($email, $password);

        if ($user->login_validate()) {
            header('Location: ' . BASE_URL . '/?rota=painel');
        } else {
            header('Location: ' . BASE_URL . '/?rota=login&erro=1');
        }
        exit;
    }

    // Encerra a sessão do usuário (Sair) - só por POST, para não ser
    // possível deslogar alguém com um link de outro site.
    public function logout()
    {
        exigirPostSeguro();
        encerrarSessao();

        header('Location: ' . BASE_URL . '/?rota=home');
        exit;
    }
}
