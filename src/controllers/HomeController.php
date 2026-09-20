<?php
class HomeController
{
    public function index()
    {
        include __DIR__ . '/../views/home/index.php';
    }

    public function sobre()
    {
        echo '<h1>Sobre o StockControl</h1>';
        echo '<p>Sistema de controle de estoque desenvolvido para a disciplina Web 2.</p>';
        echo "<p><a href='" . BASE_URL . "/?rota=home'>Voltar para o início</a></p>";
    }
}
