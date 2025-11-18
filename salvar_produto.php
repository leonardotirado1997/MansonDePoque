<?php
session_start();

// VERIFICAÇÃO DE ADMIN
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'conexao.php';

try {
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $Nome_do_produto = isset($_POST['nomeproduto']) ? trim($_POST['nomeproduto']) : null;
        $tipo = isset($_POST['tipo']) ? trim($_POST['tipo']) : null;
        $preco = isset($_POST['preco']) ? floatval($_POST['preco']) : null;

        if ($Nome_do_produto && $tipo && $preco !== null && $preco >= 0) {
            // Carregar imagem
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
                $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
            } else {
                // Se não houver imagem, usar imagem padrão
                $imagem_path = 'img/imagemdefundo.jpg';
                if (file_exists($imagem_path)) {
                    $imagem = file_get_contents($imagem_path);
                } else {
                    $imagem = null;
                }
            }

            // Definir collation antes da inserção para evitar erro
            $conexao->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
            
            // Usar bind_param correto: 'b' para BLOB
            if ($imagem !== null) {
                $sql = "INSERT INTO produtos (imagem, Nome_do_produto, tipo, preco, created_at) VALUES (?, ?, ?, ?, NOW())";
                $stmt = $conexao->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception("Erro ao preparar statement: " . $conexao->error);
                }
                
                // Usar 'b' para BLOB (binary)
                $null = null;
                $stmt->bind_param("bssd", $null, $Nome_do_produto, $tipo, $preco);
                $stmt->send_long_data(0, $imagem);
            } else {
                // Se não houver imagem, inserir sem ela
                $sql = "INSERT INTO produtos (Nome_do_produto, tipo, preco, created_at) VALUES (?, ?, ?, NOW())";
                $stmt = $conexao->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception("Erro ao preparar statement: " . $conexao->error);
                }
                
                $stmt->bind_param("ssd", $Nome_do_produto, $tipo, $preco);
            }
            
            if ($stmt->execute()) {
    
                $id_do_novo_produto = $stmt->insert_id;
                
            
                $_SESSION['escolha_message'] = 'Produto adicionado com sucesso! ';
                $_SESSION['escolha_produto_id'] = $id_do_novo_produto; 
                header("Location: escolha-admin.php");
                exit();
            } else {
                $_SESSION['message'] = 'Erro ao salvar produto: ' . $stmt->error;
                $_SESSION['message_type'] = 'danger';
                header("Location: adicionar-produto.php");
                exit();
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = 'Todos os campos são obrigatórios e válidos.';
            $_SESSION['message_type'] = 'danger';
            header("Location: adicionar-produto.php");
            exit();
        }
    } else {
        header("Location: adicionar-produto.php");
        exit();
    }
} catch (Exception $e) {
    $_SESSION['message'] = 'Erro: ' . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
    header("Location: adicionar-produto.php");
    exit();
} finally {
    $conexao->close();
}