<?php
session_start();

// VERIFICAÇÃO DE ADMIN - CORRIGIDA
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'conexao.php';

try {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // CORREÇÃO: Tabela já está correta (produtos)
        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                // CORREÇÃO: Redirecionar para escolha-admin.php
                $_SESSION['escolha_message'] = 'Produto excluído com sucesso! 🗑️';
                header("Location: escolha-admin.php");
                exit();
            } else {
                throw new Exception("Erro ao executar query: " . $stmt->error);
            }
            $stmt->close();
        } else {
            throw new Exception("Erro ao preparar statement: " . $conexao->error);
        }
    } else {
        throw new Exception("Nenhum ID fornecido para exclusão.");
    }
} catch (Exception $e) {
    $_SESSION['message'] = 'Erro: ' . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
    header("Location: adicionar-produto.php");
    exit();
} finally {
    $conexao->close();
}
?>