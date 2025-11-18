<?php
/**
 * Script para atualizar o banco de dados
 * Adiciona a coluna tipo_usuario na tabela usuarios se ela não existir
 * Execute este arquivo uma vez no navegador: http://localhost/seu-projeto/atualizar_banco.php
 */

require_once 'conexao.php';

try {
    // Verificar se a coluna tipo_usuario já existe
    $checkColumn = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'tipo_usuario'");
    
    if ($checkColumn->num_rows == 0) {
        // Adicionar coluna tipo_usuario com valor padrão 'cliente'
        $sql = "ALTER TABLE usuarios ADD COLUMN tipo_usuario VARCHAR(20) DEFAULT 'cliente' AFTER senha";
        
        if ($conn->query($sql)) {
            echo "<h2 style='color: green;'>Coluna 'tipo_usuario' adicionada com sucesso!</h2>";
            echo "<p>Usuários existentes receberam o tipo 'cliente' por padrão.</p>";
            
            // Atualizar usuários existentes para terem tipo 'cliente' se estiverem NULL
            $conn->query("UPDATE usuarios SET tipo_usuario = 'cliente' WHERE tipo_usuario IS NULL");
            
            echo "<p>✅ Usuários existentes atualizados.</p>";
            echo "<p><a href='login.php'>Voltar para o login</a></p>";
        } else {
            echo "<h2 style='color: red;'>Erro ao adicionar coluna: " . $conn->error . "</h2>";
        }
    } else {
        echo "<h2 style='color: blue;'>ℹA coluna 'tipo_usuario' já existe na tabela.</h2>";
        echo "<p><a href='login.php'>Voltar para o login</a></p>";
    }
    
    // Verificar se existe algum usuário admin (opcional - para criar um admin manualmente)
    echo "<hr>";
    echo "<h3>Usuários no banco:</h3>";
    $result = $conn->query("SELECT id, nome, email, tipo_usuario FROM usuarios");
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Tipo</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . ($row['tipo_usuario'] ?? 'cliente') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Erro: " . $e->getMessage() . "</h2>";
} finally {
    $conn->close();
}
?>

