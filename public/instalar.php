<?php
/**
 * StockControl - Instalador do banco de dados
 *
 * Acesse pelo navegador: http://localhost/StockControl/public/instalar.php
 *
 * Requisitos:
 * - Apache e MySQL ligados no XAMPP
 * - usuário root sem senha (configuração padrão do XAMPP)
 *
 * SEGURANÇA: apague este arquivo assim que a instalação terminar.
 */

declare(strict_types=1);

// ---------------------------------------------------------------
// Trava: o instalador só roda a partir da própria máquina.
// Evita que alguém na rede execute o instalador se o arquivo for
// esquecido no servidor.
// ---------------------------------------------------------------
$ipCliente   = $_SERVER['REMOTE_ADDR'] ?? '';
$ipsPermitidos = ['127.0.0.1', '::1', 'localhost'];

if (!in_array($ipCliente, $ipsPermitidos, true)) {
    http_response_code(403);
    exit('403 - O instalador só pode ser executado localmente.');
}

$host      = 'localhost';
$usuario   = 'root';
$senha     = '';
$nomeBanco = 'stockcontrol';

// Senha inicial do administrador. Troque aqui se quiser outra.
$senhaAdmin = 'Adm1n%26';

$mensagens = [];
$erro      = null;
$colunas   = [];

try {
    // 1. Conecta ao MySQL sem selecionar um banco específico.
    $pdo = new PDO(
        "mysql:host={$host};charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // 2. Cria o banco caso ele ainda não exista.
    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS `{$nomeBanco}`
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );
    $mensagens[] = "Banco '{$nomeBanco}' verificado/criado com sucesso.";

    // 3. Seleciona o banco.
    $pdo->exec("USE `{$nomeBanco}`");

    // 4. categorias (precisa existir antes de produtos, por causa da FK).
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `categorias` (
            `id` BIGINT NOT NULL AUTO_INCREMENT,
            `nome` VARCHAR(30) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $mensagens[] = "Tabela 'categorias' verificada/criada com sucesso.";

    // 5. fornecedores.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `fornecedores` (
            `id` BIGINT NOT NULL AUTO_INCREMENT,
            `cnpj` CHAR(14) NOT NULL,
            `empresa` VARCHAR(50) NOT NULL,
            `email` VARCHAR(255) NULL,
            `telefone` VARCHAR(14) NULL,
            `endereco` VARCHAR(512) NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_fornecedores_cnpj` (`cnpj`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $mensagens[] = "Tabela 'fornecedores' verificada/criada com sucesso.";

    // 6. produtos, já com as FKs.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `produtos` (
            `id` BIGINT NOT NULL AUTO_INCREMENT,
            `cod_barras` BIGINT NULL,
            `descricao` VARCHAR(255) NOT NULL,
            `qtd` INT NOT NULL DEFAULT 0,
            `estoque_minimo` INT NOT NULL DEFAULT 0,
            `preco` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `id_categoria` BIGINT NULL,
            `id_fornecedor` BIGINT NULL,
            `img_url` VARCHAR(512) NULL,
            PRIMARY KEY (`id`),
            INDEX `idx_produtos_categoria` (`id_categoria`),
            INDEX `idx_produtos_fornecedor` (`id_fornecedor`),
            CONSTRAINT `fk_produtos_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias`(`id`),
            CONSTRAINT `fk_produtos_fornecedor` FOREIGN KEY (`id_fornecedor`) REFERENCES `fornecedores`(`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $mensagens[] = "Tabela 'produtos' verificada/criada com sucesso.";

    // 7. usuarios.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `usuarios` (
            `id` BIGINT NOT NULL AUTO_INCREMENT,
            `cpf` CHAR(11) NOT NULL,
            `nome` VARCHAR(60) NOT NULL,
            `email` VARCHAR(255) NOT NULL,
            `senha` VARCHAR(512) NOT NULL,
            `perfil` ENUM('admin','user') NOT NULL DEFAULT 'user',
            `dt_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_usuarios_cpf` (`cpf`),
            UNIQUE KEY `uq_usuarios_email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $mensagens[] = "Tabela 'usuarios' verificada/criada com sucesso.";

    // 8. movimentacoes.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `movimentacoes` (
            `id` BIGINT NOT NULL AUTO_INCREMENT,
            `id_produto` BIGINT NOT NULL,
            `id_usuario` BIGINT NOT NULL,
            `tipo` ENUM('entrada','saida') NOT NULL,
            `qtd` INT NOT NULL,
            `data_hora` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            INDEX `idx_movimentacoes_produto` (`id_produto`),
            INDEX `idx_movimentacoes_usuario` (`id_usuario`),
            INDEX `idx_movimentacoes_data` (`data_hora`),
            CONSTRAINT `fk_movimentacoes_produto` FOREIGN KEY (`id_produto`) REFERENCES `produtos`(`id`),
            CONSTRAINT `fk_movimentacoes_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios`(`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $mensagens[] = "Tabela 'movimentacoes' verificada/criada com sucesso.";

    // 9. Administrador padrão, apenas se ainda não existir.
    $existeAdmin = $pdo
        ->query("SELECT COUNT(*) AS total FROM usuarios WHERE email = 'admin@administrativo.com'")
        ->fetch();

    if ((int) $existeAdmin['total'] === 0) {
        // password_hash com PASSWORD_DEFAULT gera bcrypt, o mesmo algoritmo
        // usado no database.sql. Os dois caminhos de instalação são equivalentes.
        $senhaHash = password_hash($senhaAdmin, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO usuarios (nome, cpf, email, senha, perfil)
            VALUES ('Admin', '10000000000', 'admin@administrativo.com', :senha, 'admin')
        ");
        $stmt->execute([':senha' => $senhaHash]);

        $mensagens[] = 'Usuário administrador padrão criado com sucesso.';
    } else {
        $mensagens[] = 'Usuário administrador padrão já existia — nenhuma alteração feita.';
    }

    // 10. Conferência visual da estrutura de produtos.
    $colunas = $pdo->query('DESCRIBE `produtos`')->fetchAll();

} catch (PDOException $e) {
    $erro = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação - StockControl</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 20px; line-height: 1.5; }
        .ok { padding: 12px; margin: 8px 0; background: #e8f7e8; border: 1px solid #8ac78a; border-radius: 5px; }
        .erro { padding: 12px; margin: 8px 0; background: #fde8e8; border: 1px solid #d88; border-radius: 5px; }
        .aviso { padding: 12px; margin: 16px 0; background: #fff8e1; border: 1px solid #e0c060; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        code { background: #f1f1f1; padding: 2px 5px; }
    </style>
</head>
<body>

<h1>StockControl — Instalação do banco</h1>

<?php if ($erro !== null): ?>

    <div class="erro">
        <strong>Erro ao instalar:</strong><br>
        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
    </div>

    <h2>Verifique</h2>
    <ul>
        <li>Se o MySQL está iniciado no XAMPP.</li>
        <li>Se o usuário é <code>root</code>.</li>
        <li>Se o root do seu XAMPP possui senha. Se possuir, altere a variável <code>$senha</code> neste arquivo.</li>
        <li>Se a extensão PDO MySQL está habilitada no PHP.</li>
    </ul>

<?php else: ?>

    <?php foreach ($mensagens as $mensagem): ?>
        <div class="ok"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endforeach; ?>

    <h2>Estrutura da tabela produtos</h2>

    <table>
        <thead>
            <tr>
                <th>Coluna</th><th>Tipo</th><th>Nulo?</th><th>Chave</th><th>Padrão</th><th>Extra</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($colunas as $coluna): ?>
                <tr>
                    <td><?= htmlspecialchars($coluna['Field'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($coluna['Type'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($coluna['Null'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($coluna['Key'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($coluna['Default'] ?? 'NULL'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($coluna['Extra'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Instalação concluída.</strong> As credenciais do administrador estão no
       <code>README.md</code> do projeto — elas não são exibidas aqui de propósito.</p>

    <div class="aviso">
        <strong>Próximos passos obrigatórios:</strong>
        <ol>
            <li>Entre no sistema e <strong>troque a senha do administrador</strong>.</li>
            <li><strong>Apague este arquivo</strong> (<code>public/instalar.php</code>).</li>
        </ol>
    </div>

<?php endif; ?>

</body>
</html>
