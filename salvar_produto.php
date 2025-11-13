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
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
                $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
            } else {
                $imagem = file_get_contents('img/imagemdefundo.jpg');
            }

            $sql = "INSERT INTO produtos (imagem, Nome_do_produto, tipo, preco, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conexao->prepare($sql);
            
            $stmt->bind_param("sssd", $imagem, $Nome_do_produto, $tipo, $preco);
            $stmt->send_long_data(0, $imagem);
            
            if ($stmt->execute()) {
                // ✅ CORREÇÃO: Obter o ID do novo produto inserido
                $id_do_novo_produto = $stmt->insert_id;
                
                // ✅ CORREÇÃO: Redirecionar para escolha-admin.php APÓS salvar
                $_SESSION['escolha_message'] = 'Produto adicionado com sucesso! ✅';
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