<?php
class MovementController
{
    private MovementModel $model;

    public function __construct()
    {
        $this->model = new MovementModel();
    }

    public function listar()
    {
        exigirLogin();
        $movimentacoes = $this->model->listarTodas();
        include __DIR__ . '/../views/movimentacoes/listar.php';
    }

    public function novo()
    {
        exigirLogin();
        $produtos = (new ProductModel())->listarTodos();
        include __DIR__ . '/../views/movimentacoes/novo.php';
    }

    public function criar()
    {
        exigirLogin();
        exigirPostSeguro();

        $dados = [
            'id_produto' => (int) ($_POST['id_produto'] ?? 0),
            'tipo'       => $_POST['tipo'] ?? '',
            'qtd'        => (int) ($_POST['qtd'] ?? 0),
            'id_usuario' => (int) $_SESSION['User']['id'],
        ];

        $erro = $this->validar($dados);

        if ($erro) {
            header('Location: ' . BASE_URL . '/?rota=movimentacoes/novo&erro=' . urlencode($erro));
            exit;
        }

        try {
            $this->model->registrar($dados);
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '/?rota=movimentacoes/novo&erro=' . urlencode($e->getMessage()));
            exit;
        }

        header('Location: ' . BASE_URL . '/?rota=movimentacoes&msg=registrado');
        exit;
    }

    private function validar(array $dados): ?string
    {
        if ($dados['id_produto'] <= 0) {
            return 'Selecione um produto.';
        }
        if (!in_array($dados['tipo'], ['entrada', 'saida'], true)) {
            return 'Selecione o tipo de movimentação.';
        }
        if ($dados['qtd'] <= 0) {
            return 'A quantidade deve ser maior que zero.';
        }
        return null;
    }
}
