<?php
class ReportController
{
    public function index(): void
    {
        exigirLogin();
        $inicio = $_GET['inicio'] ?? '';
        $fim = $_GET['fim'] ?? '';
        $erro = '';
        if (!$this->dataValida($inicio) || !$this->dataValida($fim)) {
            $erro = 'Informe datas válidas para consultar o período.';
            $inicio = $fim = '';
        } elseif ($fim !== '' && $inicio > $fim) {
            $erro = 'A data final deve ser igual ou posterior à inicial.';
        }

        $linhas = $erro ? [] : (new ReportModel())->porProduto($inicio, $fim);
        $totais = [
            'Movimentações' => array_sum(array_column($linhas, 'registros')),
            'Unidades recebidas' => array_sum(array_column($linhas, 'entradas')),
            'Unidades retiradas' => array_sum(array_column($linhas, 'saidas')),
            'Produtos movimentados' => count($linhas),
        ];
        include __DIR__ . '/../views/relatorios/index.php';
    }

    private function dataValida($valor): bool
    {
        if ($valor === '') return true;
        if (!is_string($valor) || !preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $valor)) return false;
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        return $data && $data->format('Y-m-d') === $valor;
    }
}
