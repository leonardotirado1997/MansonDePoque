<?php
/**
 * Script para corrigir a coluna 'imagem' na tabela produtos
 * A coluna precisa ser do tipo BLOB ou LONGBLOB para armazenar imagens binárias
 * Execute este arquivo uma vez: http://localhost/seu-projeto/corrigir_coluna_imagem.php
 */

require_once 'conexao.php';

try {
    echo "<h2>Corrigindo Coluna 'imagem' na Tabela 'produtos'</h2>";
    
    // Verificar estrutura atual da coluna
    echo "<p>1. Verificando estrutura atual da coluna 'imagem'...</p>";
    $result = $conn->query("SHOW COLUMNS FROM produtos WHERE Field = 'imagem'");
    
    if ($result && $result->num_rows > 0) {
        $column = $result->fetch_assoc();
        echo "<p>Estrutura atual: <strong>" . $column['Type'] . "</strong></p>";
        
        // Alterar para LONGBLOB (suporta até 4GB)
        echo "<p>2. Alterando coluna 'imagem' para LONGBLOB...</p>";
        $sql = "ALTER TABLE produtos MODIFY COLUMN imagem LONGBLOB";
        
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>Coluna 'imagem' alterada para LONGBLOB com sucesso!</p>";
        } else {
            echo "<p style='color: red;'>Erro ao alterar coluna: " . $conn->error . "</p>";
        }
    } else {
        // Se a coluna não existir, criar
        echo "<p>2. Coluna 'imagem' não encontrada. Criando coluna...</p>";
        $sql = "ALTER TABLE produtos ADD COLUMN imagem LONGBLOB AFTER id";
        
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>Coluna 'imagem' criada como LONGBLOB com sucesso!</p>";
        } else {
            echo "<p style='color: red;'>Erro ao criar coluna: " . $conn->error . "</p>";
        }
    }
    
    // Verificar estrutura final
    echo "<p>3. Verificando estrutura final...</p>";
    $result = $conn->query("SHOW COLUMNS FROM produtos WHERE Field = 'imagem'");
    if ($result && $result->num_rows > 0) {
        $column = $result->fetch_assoc();
        echo "<p style='color: green;'>Estrutura final: <strong>" . $column['Type'] . "</strong></p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>Correção concluída!</h3>";
    echo "<p>Agora você pode adicionar produtos com imagens sem erros.</p>";
    echo "<p><a href='adicionar-produto.php'>Voltar para o Painel Admin</a></p>";
    
} catch (Exception $e) {
    echo "<h3 style='color: red;'>Erro: " . $e->getMessage() . "</h3>";
    echo "<p>Detalhes: " . $conn->error . "</p>";
} finally {
    $conn->close();
}
?>

