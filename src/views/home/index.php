<?php
$pagina = 'Início';
require __DIR__ . '/cabecalho.php';
?>
    <main id="conteudo" tabindex="-1" class="inicio">
        <section>
            <span class="login-eyebrow">GESTÃO DE ESTOQUE</span>
            <h1>Saiba quando repor seus produtos.</h1>
            <p>Registre entradas e saídas, acompanhe o saldo de cada item e veja quais produtos atingiram o estoque mínimo.</p>
            <div class="atalhos">
                <a class="botao" href="<?= BASE_URL ?>/?rota=login">Acessar o sistema</a>
                <a class="botao secundario" href="<?= BASE_URL ?>/?rota=usuarios/novo">Criar conta</a>
            </div>
        </section>
        <section class="cartao exemplo" aria-labelledby="titulo-exemplo">
            <div class="linha">
                <h2 id="titulo-exemplo">Resumo do estoque</h2>
                <span class="etiqueta">Exemplo</span>
            </div>
            <ul>
                <?php foreach (['Mouse sem fio' => [25, 10], 'Teclado USB' => [8, 8], 'Cabo HDMI' => [2, 5]] as $nome => [$qtd, $min]): ?>
                    <li>
                        <div>
                            <strong><?= $nome ?></strong>
                            <small><?= $qtd ?> un. em estoque · Mínimo: <?= $min ?></small>
                        </div>
                        <span class="etiqueta <?= $qtd > $min ? 'normal' : 'aviso' ?>">
                            <?= $qtd > $min ? 'Normal' : ($qtd === $min ? 'No mínimo' : 'Abaixo do mínimo') ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
<?php require __DIR__ . '/rodape.php'; ?>
