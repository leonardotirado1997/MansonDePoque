<?php 
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
require_once 'conexao.php';

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = intval($_POST['id']);
        $codigo = trim($_POST['Nome_do-produto']);
        $tipo = trim($_POST['tipo']);
        $preco = filter_var($_POST['preco'], FILTER_VALIDATE_FLOAT);
        if ($id && $Nome_do_produto && $tipo && $preco !== false) {
            $sql = "UPDATE produtos SET Nome_do_produto=?, tipo=?, preco=? WHERE id=?";
            $stmt = $conexao->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssssi", $Nome_do_produto, $tipo, $marca, $preco,$id);
                if ($stmt->execute()) {
                    $_SESSION['message'] = 'Produto atualizado com sucesso!';
                    $_SESSION['message_type'] = 'primary';
                    header("Location: adicionar-produtos.php");
                    exit();
                } else {
                    $_SESSION['message'] = 'Erro ao atualizar produto.';
                    $_SESSION['message_type'] = 'danger';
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
        throw new Exception("Invalid request method.");
    }
} catch (Exception $e) {
    $_SESSION['message'] = 'Error: ' . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
    header('Location: adicionar-produtos.php');
    exit();
} finally {
    $conexao->close();
}
?>