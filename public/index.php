<?php

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
require_once __DIR__ . '/../src/config/auth.php';

spl_autoload_register(function ($class) {
    foreach (['controllers', 'models', 'config'] as $pasta) {
        $file = __DIR__ . '/../src/' . $pasta . '/' . $class . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

/**
 * Tabela de rotas.
 *
 * Cada rota declara QUAIS métodos HTTP aceita. Isso é o que impede, por exemplo,
 * que uma exclusão seja disparada por um simples GET (link, <img src>, prefetch
 * do navegador ou um crawler). Tudo que altera dados só existe em POST.
 */
$rotas = [
    'home'                     => ['GET'  => ['HomeController',     'index']],
    'sobre'                    => ['GET'  => ['HomeController',     'sobre']],

    'login'                    => ['GET'  => ['LoginController',    'index'],
                                   'POST' => ['LoginController',    'login']],
    'logout'                   => ['POST' => ['LoginController',    'logout']],

    'relatorios'               => ['GET'  => ['ReportController',   'index']],
    'painel'                   => ['GET'  => ['PainelController',   'index']],

    'usuarios'                 => ['GET'  => ['UserController',     'listar']],
    'usuarios/novo'            => ['GET'  => ['UserController',     'novo']],
    'usuarios/criar'           => ['POST' => ['UserController',     'criar']],
    'usuarios/alterar-perfil'  => ['POST' => ['UserController',     'alterarPerfil']],
    'usuarios/deletar'         => ['POST' => ['UserController',     'deletar']],

    'produtos'                 => ['GET'  => ['ProductController',  'listar']],
    'produtos/novo'            => ['GET'  => ['ProductController',  'novo']],
    'produtos/criar'           => ['POST' => ['ProductController',  'criar']],
    'produtos/editar'          => ['GET'  => ['ProductController',  'editar']],
    'produtos/atualizar'       => ['POST' => ['ProductController',  'atualizar']],
    'produtos/deletar'         => ['POST' => ['ProductController',  'deletar']],
    'produtos/estoque-baixo'   => ['GET'  => ['ProductController',  'estoqueBaixo']],

    'categorias'               => ['GET'  => ['CategoryController', 'listar']],
    'categorias/novo'          => ['GET'  => ['CategoryController', 'novo']],
    'categorias/criar'         => ['POST' => ['CategoryController', 'criar']],
    'categorias/editar'        => ['GET'  => ['CategoryController', 'editar']],
    'categorias/atualizar'     => ['POST' => ['CategoryController', 'atualizar']],
    'categorias/deletar'       => ['POST' => ['CategoryController', 'deletar']],

    'fornecedores'             => ['GET'  => ['SupplierController', 'listar']],
    'fornecedores/novo'        => ['GET'  => ['SupplierController', 'novo']],
    'fornecedores/criar'       => ['POST' => ['SupplierController', 'criar']],
    'fornecedores/editar'      => ['GET'  => ['SupplierController', 'editar']],
    'fornecedores/atualizar'   => ['POST' => ['SupplierController', 'atualizar']],
    'fornecedores/deletar'     => ['POST' => ['SupplierController', 'deletar']],

    'movimentacoes'            => ['GET'  => ['MovementController', 'listar']],
    'movimentacoes/novo'       => ['GET'  => ['MovementController', 'novo']],
    'movimentacoes/criar'      => ['POST' => ['MovementController', 'criar']],
];

$rota   = trim($_GET['rota'] ?? 'home', '/');
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($rota === '') {
    $rota = 'home';
}

// 404 - rota inexistente
if (!isset($rotas[$rota])) {
    http_response_code(404);
    echo '<h1>404 - Página não encontrada</h1>';
    echo '<p>A página que você procurou não existe.</p>';
    echo "<p><a href='" . BASE_URL . "/?rota=home'>Voltar para o início</a></p>";
    exit;
}

// 405 - a rota existe, mas não nesse método
if (!isset($rotas[$rota][$metodo])) {
    http_response_code(405);
    header('Allow: ' . implode(', ', array_keys($rotas[$rota])));
    echo '<h1>405 - Método não permitido</h1>';
    echo '<p>Esta operação precisa ser feita pelo formulário correspondente.</p>';
    echo "<p><a href='" . BASE_URL . "/?rota=home'>Voltar para o início</a></p>";
    exit;
}

[$classe, $acao] = $rotas[$rota][$metodo];

$controller = new $classe();
$controller->$acao();
