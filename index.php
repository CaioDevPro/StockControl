<?php
/**
 * Redireciona a raiz do projeto para a pasta pública.
 *
 * Sem este arquivo, acessar http://localhost/StockControl/ pode exibir a
 * listagem de diretórios do Apache, expondo src/, .git/ e o database.sql.
 */
header('Location: public/', true, 302);
exit;
