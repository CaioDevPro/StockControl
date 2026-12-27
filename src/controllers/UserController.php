<?php
class UserController
{
    // Mostra o formulário de cadastro público
    public function novo()
    {
        include __DIR__ . '/../views/usuarios/novo.php';
    }

    // Processa o formulário de cadastro (Create)
    public function criar()
    {
        exigirPostSeguro();

        $nome     = trim($_POST['nome'] ?? '');
        $cpf      = str_replace(['.', '-'], '', trim($_POST['cpf'] ?? ''));
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $erro = $this->validar($nome, $cpf, $email, $password);

        if (!$erro && $_POST['password'] !== ($_POST['confirmacao'] ?? null)) {
            $erro = 'As senhas não coincidem. Repita a senha informada.';
        }

        if ($erro) {
            header('Location: ' . BASE_URL . '/?rota=usuarios/novo&erro=' . urlencode($erro));
            exit;
        }

        try {
            $user = new User($email, $password);
            $user->cadastrar($nome, $cpf);
        } catch (PDOException $e) {
            // Código 23000 = violação de UNIQUE (email ou CPF já cadastrado)
            if ($e->getCode() === '23000') {
                header('Location: ' . BASE_URL . '/?rota=usuarios/novo&erro=' . urlencode('E-mail ou CPF já cadastrado.'));
                exit;
            }
            throw $e;
        }

        header('Location: ' . BASE_URL . '/?rota=login&msg=cadastrado');
        exit;
    }

    // Validações básicas do cadastro
    private function validar(string $nome, string $cpf, string $email, string $password): ?string
    {
        if ($nome === '') {
            return 'O nome é obrigatório.';
        }
        if ($cpf === '' || strlen($cpf) !== 11 || !ctype_digit($cpf)) {
            return 'O CPF deve conter exatamente 11 números.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Informe um e-mail válido.';
        }
        if (strlen($password) < 6) {
            return 'A senha deve ter no mínimo 6 caracteres.';
        }
        return null;
    }

    // Lista todos os usuários (apenas administradores) - RF25
    public function listar()
    {
        exigirAdmin();
        $model    = new UserModel();
        $usuarios = $model->listarTodos();
        include __DIR__ . '/../views/usuarios/listar.php';
    }

    // Alterna o perfil de um usuário entre admin e user - RF25
    public function alterarPerfil()
    {
        exigirAdmin();
        exigirPostSeguro();

        $id         = (int) ($_POST['id'] ?? 0);
        $novoPerfil = $_POST['perfil'] ?? '';

        if (!in_array($novoPerfil, ['admin', 'user'], true)) {
            header('Location: ' . BASE_URL . '/?rota=usuarios&msg=erro_perfil');
            exit;
        }

        if ($id === (int) $_SESSION['User']['id']) {
            header('Location: ' . BASE_URL . '/?rota=usuarios&msg=nao_pode_alterar_proprio');
            exit;
        }

        $model = new UserModel();
        $model->atualizarPerfil($id, $novoPerfil);

        header('Location: ' . BASE_URL . '/?rota=usuarios&msg=perfil_atualizado');
        exit;
    }

    // Remove um usuário do sistema - RF25
    public function deletar()
    {
        exigirAdmin();
        exigirPostSeguro();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id === (int) $_SESSION['User']['id']) {
            header('Location: ' . BASE_URL . '/?rota=usuarios&msg=nao_pode_excluir_proprio');
            exit;
        }

        $model = new UserModel();

        try {
            $model->deletar($id);
        } catch (PDOException $e) {
            // 23000 = o usuário tem movimentações registradas (FK)
            if ($e->getCode() === '23000') {
                header('Location: ' . BASE_URL . '/?rota=usuarios&msg=em_uso');
                exit;
            }
            throw $e;
        }

        header('Location: ' . BASE_URL . '/?rota=usuarios&msg=excluido');
        exit;
    }
}
