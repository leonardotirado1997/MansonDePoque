<?php
require_once 'conexao.php';
session_start();

// Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];
    
    // Verifica se produto já está no carrinho
    $sql_verifica = "SELECT * FROM carrinho WHERE usuario_id = ? AND produto_id = ?";
    $stmt = $conn->prepare($sql_verifica);
    $stmt->bind_param("ii", $usuario_id, $produto_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Atualiza quantidade se já existir
        $sql_update = "UPDATE carrinho SET quantidade = quantidade + ? WHERE usuario_id = ? AND produto_id = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("iii", $quantidade, $usuario_id, $produto_id);
    } else {
        // Insere novo item
        $sql_insert = "INSERT INTO carrinho (usuario_id, produto_id, quantidade, data_adicionado) 
                      VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("iii", $usuario_id, $produto_id, $quantidade);
    }
    
    if ($stmt->execute()) {
        header("Location: carrinho-compras.php");
        exit;
    } else {
        echo "Erro ao adicionar ao carrinho";
    }
}
?><?php
require_once 'conexao.php';
session_start();

// Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];
    
    // Verifica se produto já está no carrinho
    $sql_verifica = "SELECT * FROM carrinho WHERE usuario_id = ? AND produto_id = ?";
    $stmt = $conn->prepare($sql_verifica);
    $stmt->bind_param("ii", $usuario_id, $produto_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Atualiza quantidade se já existir
        $sql_update = "UPDATE carrinho SET quantidade = quantidade + ? WHERE usuario_id = ? AND produto_id = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("iii", $quantidade, $usuario_id, $produto_id);
    } else {
        // Insere novo item
        $sql_insert = "INSERT INTO carrinho (usuario_id, produto_id, quantidade, data_adicionado) 
                      VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("iii", $usuario_id, $produto_id, $quantidade);
    }
    
    if ($stmt->execute()) {
        header("Location: carrinho-compras.php");
        exit;
    } else {
        echo "Erro ao adicionar ao carrinho";
    }
}
?>