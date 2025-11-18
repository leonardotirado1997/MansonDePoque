<?php
session_start();

// VERIFICAÇÃO DE ADMIN - CORRIGIDA
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'conexao.php';

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = intval($_POST['id']);
        $Nome_do_produto = trim($_POST['Nome_do_produto']); // CORREÇÃO: nome correto
        $tipo = trim($_POST['tipo']);
        $preco = floatval($_POST['preco']); // CORREÇÃO: floatval em vez de filter_var
        
        // CORREÇÃO: Validação com variáveis corretas
        if ($id && $Nome_do_produto && $tipo && $preco >= 0) {
            
            // Definir collation antes da atualização para evitar erro
            $conexao->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
            
            // CORREÇÃO: Verificar se foi enviada nova imagem
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
                $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
                $sql = "UPDATE produtos SET imagem=?, Nome_do_produto=?, tipo=?, preco=? WHERE id=?";
                $stmt = $conexao->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Erro ao preparar statement: " . $conexao->error);
                }
                // Usar 'b' para BLOB (binary) no primeiro parâmetro
                $null = null;
                $stmt->bind_param("bssdi", $null, $Nome_do_produto, $tipo, $preco, $id);
                $stmt->send_long_data(0, $imagem); // Para blob
            } else {
                // Sem nova imagem, atualizar só os dados
                $sql = "UPDATE produtos SET Nome_do_produto=?, tipo=?, preco=? WHERE id=?";
                $stmt = $conexao->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Erro ao preparar statement: " . $conexao->error);
                }
                $stmt->bind_param("ssdi", $Nome_do_produto, $tipo, $preco, $id);
            }
            
            if ($stmt) {
                if ($stmt->execute()) {
                    // CORREÇÃO: Redirecionar para escolha-admin.php
                    $_SESSION['escolha_message'] = 'Produto editado com sucesso!';
                    $_SESSION['escolha_produto_id'] = $id;
                    header("Location: escolha-admin.php");
                    exit();
                } else {
                    throw new Exception("Erro ao executar a query: " . $stmt->error);
                }
                $stmt->close();
            } else {
                throw new Exception("Erro ao preparar o statement: " . $conexao->error);
            }
        } else {
            throw new Exception("Todos os campos são obrigatórios e válidos.");
        }
    } else {
        throw new Exception("Método de requisição inválido.");
    }
} catch (Exception $e) {
    $_SESSION['message'] = 'Erro: ' . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
    header('Location: adicionar-produto.php'); // CORREÇÃO: nome do arquivo
    exit();
} finally {
    $conexao->close();
}
?>