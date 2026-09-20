<?php
class PainelController
{
    public function index()
    {
        exigirLogin();

        $produtoModel = new ProductModel();

        $produtos      = $produtoModel->listarTodos();
        $categorias    = (new CategoryModel())->listarTodos();
        $fornecedores  = (new SupplierModel())->listarTodos();
        $estoqueBaixo  = $produtoModel->listarEstoqueBaixo();
        $movimentacoes = (new MovementModel())->listarTodas();

        $totais = [
            'produtos'      => count($produtos),
            'categorias'    => count($categorias),
            'fornecedores'  => count($fornecedores),
            'estoque_baixo' => count($estoqueBaixo),
        ];

        // Prévia no painel; a lista completa fica nas telas de cada módulo
        $estoqueBaixoTop       = array_slice($estoqueBaixo, 0, 5);
        $movimentacoesRecentes = array_slice($movimentacoes, 0, 5);

        include __DIR__ . '/../views/painel/index.php';
    }
}
