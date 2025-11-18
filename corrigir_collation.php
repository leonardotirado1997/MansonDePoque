<?php
/**
 * Script para corrigir problemas de collation no banco de dados
 * Execute este arquivo uma vez: http://localhost/seu-projeto/corrigir_collation.php
 */

require_once 'conexao.php';

try {
    echo "<h2>Corrigindo Collation do Banco de Dados</h2>";
    
    // 1. Alterar collation do banco de dados
    echo "<p>1. Alterando collation do banco de dados...</p>";
    $conn->query("ALTER DATABASE maison_depoque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Banco de dados atualizado</p>";
    
    // 2. Alterar collation da tabela usuarios
    echo "<p>2. Alterando collation da tabela 'usuarios'...</p>";
    $conn->query("ALTER TABLE usuarios CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Tabela 'usuarios' atualizada</p>";
    
    // 3. Alterar collation da tabela produtos
    echo "<p>3. Alterando collation da tabela 'produtos'...</p>";
    $conn->query("ALTER TABLE produtos CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Tabela 'produtos' atualizada</p>";
    
    // 4. Alterar collation da tabela carrinho (se existir)
    $checkCarrinho = $conn->query("SHOW TABLES LIKE 'carrinho'");
    if ($checkCarrinho && $checkCarrinho->num_rows > 0) {
        echo "<p>4. Alterando collation da tabela 'carrinho'...</p>";
        $conn->query("ALTER TABLE carrinho CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p style='color: green;'>✅ Tabela 'carrinho' atualizada</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Correção concluída com sucesso!</h3>";
    echo "<p>Agora você pode adicionar produtos sem erros de collation.</p>";
    echo "<p><a href='adicionar-produto.php'>Voltar para o Painel Admin</a></p>";
    
} catch (Exception $e) {
    echo "<h3 style='color: red;'>Erro: " . $e->getMessage() . "</h3>";
    echo "<p>Detalhes: " . $conn->error . "</p>";
} finally {
    $conn->close();
}
?>

