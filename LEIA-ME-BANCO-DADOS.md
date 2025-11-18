# 📊 Banco de Dados - Maison D'Epoque

## 📁 Arquivo SQL

O arquivo `banco_dados.sql` contém a estrutura completa do banco de dados do projeto.

## 🚀 Como Usar

### Opção 1: phpMyAdmin
1. Abra o phpMyAdmin
2. Clique em "Importar"
3. Selecione o arquivo `banco_dados.sql`
4. Clique em "Executar"

### Opção 2: MySQL via Terminal/Command Line
```bash
mysql -u root -p < banco_dados.sql
```

### Opção 3: MySQL via Linha de Comando
```sql
SOURCE /caminho/para/banco_dados.sql;
```

## 📋 Estrutura das Tabelas

### 1. Tabela `usuarios`
Armazena informações dos usuários (clientes e administradores).

**Campos:**
- `id` - ID único do usuário (AUTO_INCREMENT)
- `nome` - Nome completo do usuário
- `email` - Email do usuário (UNIQUE)
- `senha` - Senha criptografada (usando password_hash)
- `tipo_usuario` - Tipo: 'cliente' ou 'admin' (padrão: 'cliente')
- `created_at` - Data de criação
- `updated_at` - Data de atualização

### 2. Tabela `produtos`
Armazena informações dos produtos da loja.

**Campos:**
- `id` - ID único do produto (AUTO_INCREMENT)
- `imagem` - Imagem do produto em formato binário (LONGBLOB)
- `Nome_do_produto` - Nome do produto
- `tipo` - Categoria do produto (Discos, CD, DVD, Bonecas, Outros)
- `preco` - Preço do produto (DECIMAL 10,2)
- `created_at` - Data de criação
- `updated_at` - Data de atualização

### 3. Tabela `carrinho`
Armazena itens do carrinho de compras.

**Campos:**
- `id` - ID único do item (AUTO_INCREMENT)
- `usuario_id` - ID do usuário (FOREIGN KEY → usuarios.id)
- `produto_id` - ID do produto (FOREIGN KEY → produtos.id)
- `quantidade` - Quantidade do produto (padrão: 1)
- `data_adicionado` - Data em que foi adicionado ao carrinho
- `updated_at` - Data de atualização

## 🔐 Credenciais de Exemplo

O arquivo SQL inclui dois usuários de exemplo:

### Admin
- **Email:** admin@maisondepoque.com
- **Senha:** admin123
- **Tipo:** admin

### Cliente
- **Email:** cliente@teste.com
- **Senha:** cliente123
- **Tipo:** cliente

⚠️ **IMPORTANTE:** Altere essas senhas em produção!

## 🛠️ Scripts de Manutenção

O projeto inclui scripts úteis para manutenção do banco:

1. **atualizar_banco.php** - Adiciona coluna `tipo_usuario` se não existir
2. **corrigir_collation.php** - Corrige problemas de collation
3. **corrigir_coluna_imagem.php** - Corrige tipo da coluna `imagem` para LONGBLOB
4. **criar_admin.php** - Interface para tornar usuários admin

## 📝 Notas Importantes

1. **Collation:** Todas as tabelas usam `utf8mb4_unicode_ci` para suportar caracteres especiais
2. **Senhas:** Sempre use `password_hash()` do PHP para criptografar senhas
3. **Imagens:** A coluna `imagem` é LONGBLOB (suporta até 4GB)
4. **Foreign Keys:** A tabela `carrinho` tem relacionamentos com `usuarios` e `produtos`
5. **Backup:** Faça backup regular, especialmente da tabela `produtos`

## 🔄 Atualizações Futuras

Se precisar adicionar novas tabelas ou campos, atualize este arquivo SQL e a documentação.

