<?php
class ReportModel
{
    public function porProduto(string $inicio, string $fim): array
    {
        $sql = "SELECT p.id, p.descricao, COUNT(*) AS registros,
                       SUM(CASE WHEN m.tipo = 'entrada' THEN m.qtd ELSE 0 END) AS entradas,
                       SUM(CASE WHEN m.tipo = 'saida' THEN m.qtd ELSE 0 END) AS saidas
                FROM movimentacoes m
                JOIN produtos p ON p.id = m.id_produto";
        $condicoes = [];
        $params = [];
        if ($inicio !== '') {
            $condicoes[] = 'm.data_hora >= :inicio';
            $params['inicio'] = $inicio . ' 00:00:00';
        }
        if ($fim !== '') {
            $condicoes[] = 'm.data_hora <= :fim';
            $params['fim'] = $fim . ' 23:59:59';
        }
        if ($condicoes) {
            $sql .= ' WHERE ' . implode(' AND ', $condicoes);
        }
        $sql .= ' GROUP BY p.id, p.descricao ORDER BY registros DESC, p.descricao, p.id';
        $stmt = Database::getConexao()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
