<?php
$pagina = 'Sobre';
require __DIR__ . '/cabecalho.php';
?>
    <main id="conteudo" tabindex="-1" class="sobre">
        <header>
            <span class="login-eyebrow">SOBRE O PROJETO</span>
            <h1>Sobre o StockControl</h1>
            <p>Caio e Edrey desenvolveram o StockControl em Web II para ajudar pequenos e médios comércios a controlar o estoque. Em Web III, a dupla aprimorou a navegação, a acessibilidade e o uso em celulares.</p>
        </header>
        <div class="detalhes">
            <section class="cartao">
                <h2>O que o sistema faz</h2>
                <ul>
                    <li>Organiza produtos por categoria e fornecedor.</li>
                    <li>Registra entradas e saídas com data, hora e responsável.</li>
                    <li>Destaca no painel os itens que atingiram o mínimo de estoque.</li>
                    <li>Resume as movimentações em relatórios por período.</li>
                    <li>Diferencia as permissões de usuários e administradores.</li>
                </ul>
            </section>
            <section class="cartao">
                <h2>Como foi desenvolvido</h2>
                <p>A interface usa HTML5, CSS3 e JavaScript. O servidor usa PHP orientado a objetos e a arquitetura MVC.</p>
                <p>O sistema acessa o banco MySQL ou MariaDB por meio de PDO, com consultas preparadas.</p>
                <a href="<?= BASE_URL ?>/?rota=login">Acessar o sistema →</a>
            </section>
        </div>
    </main>
<?php require __DIR__ . '/rodape.php'; ?>
