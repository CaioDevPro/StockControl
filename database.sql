-- ============================================================
-- StockControl - Script de criação do banco de dados
-- ============================================================
-- Como usar:
-- 1. Abra o phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Clique em "SQL" no menu superior (sem selecionar nenhum banco)
-- 3. Cole todo o conteúdo deste arquivo e clique em "Executar"
--
-- Alternativa: use o instalador automático em public/instalar.php
-- ============================================================

CREATE DATABASE IF NOT EXISTS `stockcontrol`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `stockcontrol`;

-- ------------------------------------------------------------
-- Tabela: categorias
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categorias` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(30) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: fornecedores
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fornecedores` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `cnpj` CHAR(14) NOT NULL,
    `empresa` VARCHAR(50) NOT NULL,
    `email` VARCHAR(255) NULL,
    `telefone` VARCHAR(14) NULL,
    `endereco` VARCHAR(512) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_fornecedores_cnpj` (`cnpj`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: produtos
-- ------------------------------------------------------------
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: usuarios
-- ------------------------------------------------------------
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: movimentacoes
-- ------------------------------------------------------------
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Usuário administrador padrão
-- Email: admin@administrativo.com
-- Senha: Adm1n%26
--
-- CORREÇÃO 1: o hash agora é bcrypt ($2y$), que é o algoritmo que o PHP usa
-- em PASSWORD_DEFAULT e que funciona em qualquer instalação. O hash argon2id
-- anterior falhava em PHP compilado sem suporte a Argon2 (caso comum no XAMPP
-- para Windows), impedindo o login do administrador.
--
-- CORREÇÃO 2: adicionado FROM DUAL. MySQL/MariaDB não aceitam um SELECT com
-- WHERE sem uma origem de dados, e o script inteiro parava com erro de sintaxe.
-- ------------------------------------------------------------
INSERT INTO `usuarios` (`nome`, `cpf`, `email`, `senha`, `perfil`)
SELECT 'Admin', '10000000000', 'admin@administrativo.com',
       '$2y$10$jKdUVlP5jqYX4pSmKQUxOORsNhB0CwUQm3AG.Da.xFxml41c/d0NG',
       'admin'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM `usuarios` WHERE `email` = 'admin@administrativo.com'
);
