<?php
class ProductModel
{
    // CREATE - Cadastra um novo produto
    public function criar(array $dados): bool
    {
        $sql = 'INSERT INTO produtos (descricao, qtd, estoque_minimo, preco, id_categoria, id_fornecedor)
                VALUES (:descricao, :qtd, :estoque_minimo, :preco, :id_categoria, :id_fornecedor)';

        $stmt = Database::getConexao()->prepare($sql);

        return $stmt->execute([
            ':descricao'      => $dados['descricao'],
            ':qtd'            => $dados['qtd'],
            ':estoque_minimo' => $dados['estoque_minimo'],
            ':preco'          => $dados['preco'],
            ':id_categoria'   => $dados['id_categoria'] ?: null,
            ':id_fornecedor'  => $dados['id_fornecedor'] ?: null,
        ]);
    }

    // READ - Lista todos os produtos
    public function listarTodos(): array
    {
        $sql  = 'SELECT * FROM produtos ORDER BY id DESC';
        $stmt = Database::getConexao()->query($sql);
        return $stmt->fetchAll();
    }

    // READ - Busca um único produto pelo ID
    public function buscarPorId(int $id): array|false
    {
        $sql  = 'SELECT * FROM produtos WHERE id = :id';
        $stmt = Database::getConexao()->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * UPDATE - Atualiza o cadastro de um produto.
     *
     * A coluna `qtd` NÃO entra neste UPDATE de propósito: o saldo do estoque só
     * pode mudar por uma movimentação de entrada/saída, que fica registrada no
     * histórico. Assim não existe caminho para alterar estoque sem deixar rastro.
     */
    public function atualizar(int $id, array $dados): bool
    {
        $sql = 'UPDATE produtos
                SET descricao = :descricao,
                    estoque_minimo = :estoque_minimo,
                    preco = :preco,
                    id_categoria = :id_categoria,
                    id_fornecedor = :id_fornecedor
                WHERE id = :id';

        $stmt = Database::getConexao()->prepare($sql);

        return $stmt->execute([
            ':id'             => $id,
            ':descricao'      => $dados['descricao'],
            ':estoque_minimo' => $dados['estoque_minimo'],
            ':preco'          => $dados['preco'],
            ':id_categoria'   => $dados['id_categoria'] ?: null,
            ':id_fornecedor'  => $dados['id_fornecedor'] ?: null,
        ]);
    }

    // DELETE - Remove um produto pelo ID
    public function deletar(int $id): bool
    {
        $sql  = 'DELETE FROM produtos WHERE id = :id';
        $stmt = Database::getConexao()->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * READ - Produtos abaixo do estoque mínimo (RF27).
     *
     * Usa <= para que um produto exatamente no mínimo também gere alerta, mas
     * ignora quem tem mínimo 0 (senão todo produto zerado apareceria aqui).
     */
    public function listarEstoqueBaixo(): array
    {
        $sql  = 'SELECT * FROM produtos
                 WHERE estoque_minimo > 0 AND qtd <= estoque_minimo
                 ORDER BY qtd ASC';
        $stmt = Database::getConexao()->query($sql);
        return $stmt->fetchAll();
    }
}
