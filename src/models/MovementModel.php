<?php
class MovementModel {

    // Registra uma movimentação E atualiza o estoque do produto, como uma operação só
    public function registrar(array $dados): bool {
        $pdo = Database::getConexao();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT qtd FROM produtos WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $dados['id_produto']]);
            $produto = $stmt->fetch();

            if (!$produto) {
                throw new Exception('Produto não encontrado.');
            }

            $qtdAtual = (int)$produto['qtd'];

            if ($dados['tipo'] === 'entrada') {
                $novaQtd = $qtdAtual + $dados['qtd'];
            } else {
                $novaQtd = $qtdAtual - $dados['qtd'];
                if ($novaQtd < 0) {
                    throw new Exception('Estoque insuficiente para essa saída.');
                }
            }

            $stmt = $pdo->prepare("UPDATE produtos SET qtd = :qtd WHERE id = :id");
            $stmt->execute([':qtd' => $novaQtd, ':id' => $dados['id_produto']]);

            $stmt = $pdo->prepare("
                INSERT INTO movimentacoes (id_produto, id_usuario, tipo, qtd)
                VALUES (:id_produto, :id_usuario, :tipo, :qtd)
            ");
            $stmt->execute([
                ':id_produto' => $dados['id_produto'],
                ':id_usuario' => $dados['id_usuario'],
                ':tipo'       => $dados['tipo'],
                ':qtd'        => $dados['qtd'],
            ]);

            $pdo->commit();
            return true;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // Lista o histórico, já trazendo nome do produto e do usuário (via JOIN)
    public function listarTodas(): array {
        $sql = "SELECT m.id, m.tipo, m.qtd, m.data_hora,
                       p.descricao AS produto_nome,
                       u.nome AS usuario_nome
                FROM movimentacoes m
                JOIN produtos p ON p.id = m.id_produto
                JOIN usuarios u ON u.id = m.id_usuario
                ORDER BY m.data_hora DESC";
        $stmt = Database::getConexao()->query($sql);
        return $stmt->fetchAll();
    }
}