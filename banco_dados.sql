-- =====================================================
-- BANCO DE DADOS - MAISON D'EPOQUE
-- =====================================================
-- Este arquivo contém a estrutura completa do banco de dados
-- Execute este script no MySQL/phpMyAdmin para criar o banco
-- =====================================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS maison_depoque 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE maison_depoque;

-- =====================================================
-- TABELA: usuarios
-- Armazena informações dos usuários (clientes e admins)
-- =====================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo_usuario VARCHAR(20) DEFAULT 'cliente' COMMENT 'cliente ou admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo_usuario (tipo_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: produtos
-- Armazena informações dos produtos da loja
-- =====================================================
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imagem LONGBLOB COMMENT 'Imagem do produto em formato binário',
    Nome_do_produto VARCHAR(255) NOT NULL,
    tipo VARCHAR(100) NOT NULL COMMENT 'Tipo/categoria do produto (ex: Discos, CD, DVD, Bonecas, Outros)',
    preco DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: carrinho
-- Armazena itens do carrinho de compras dos usuários
-- =====================================================
CREATE TABLE IF NOT EXISTS carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    data_adicionado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_usuario_produto (usuario_id, produto_id),
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_produto_id (produto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERIR DADOS DE EXEMPLO (OPCIONAL)
-- =====================================================

-- Inserir usuário admin de exemplo
-- Senha: admin123 (hash gerado com password_hash)
INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES
('Admin Principal', 'admin@maisondepoque.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE nome=nome;

-- Inserir usuário cliente de exemplo
-- Senha: cliente123 (hash gerado com password_hash)
INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES
('Cliente Teste', 'cliente@teste.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente')
ON DUPLICATE KEY UPDATE nome=nome;

-- =====================================================
-- COMENTÁRIOS E OBSERVAÇÕES
-- =====================================================
/*
NOTAS IMPORTANTES:

1. COLLATION:
   - Todas as tabelas usam utf8mb4_unicode_ci para suportar caracteres especiais
   - Isso evita erros de conversão de collation

2. SENHAS:
   - As senhas devem ser armazenadas usando password_hash() do PHP
   - NUNCA armazene senhas em texto plano
   - Os exemplos acima são apenas para demonstração

3. IMAGENS:
   - A coluna 'imagem' na tabela 'produtos' é do tipo LONGBLOB
   - Isso permite armazenar imagens de até 4GB
   - Alternativa: armazenar apenas o caminho da imagem e salvar arquivos no servidor

4. CHAVES ESTRANGEIRAS:
   - A tabela 'carrinho' tem relacionamentos com 'usuarios' e 'produtos'
   - ON DELETE CASCADE: se um usuário ou produto for deletado, os itens do carrinho também serão

5. ÍNDICES:
   - Índices foram criados em campos frequentemente consultados para melhor performance

6. TIPO_USUARIO:
   - Valores possíveis: 'cliente' ou 'admin'
   - Por padrão, novos usuários são 'cliente'
   - Use o script criar_admin.php para tornar um usuário admin

7. PARA CRIAR UM ADMIN:
   - Execute: UPDATE usuarios SET tipo_usuario = 'admin' WHERE email = 'email@exemplo.com';
   - Ou use o script criar_admin.php

8. BACKUP:
   - Faça backup regular do banco de dados
   - Especialmente da tabela 'produtos' que contém imagens binárias
*/

-- =====================================================
-- VERIFICAÇÕES ÚTEIS
-- =====================================================

-- Ver estrutura de uma tabela
-- SHOW CREATE TABLE usuarios;
-- SHOW CREATE TABLE produtos;
-- SHOW CREATE TABLE carrinho;

-- Ver todos os usuários
-- SELECT id, nome, email, tipo_usuario FROM usuarios;

-- Ver todos os produtos
-- SELECT id, Nome_do_produto, tipo, preco, created_at FROM produtos;

-- Ver itens do carrinho de um usuário
-- SELECT c.*, p.Nome_do_produto, p.preco 
-- FROM carrinho c 
-- JOIN produtos p ON c.produto_id = p.id 
-- WHERE c.usuario_id = 1;

-- =====================================================
-- FIM DO SCRIPT
-- =====================================================

