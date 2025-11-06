<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once 'conexao.php';

try {
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $codigo = isset($_POST['Nome_do_produto']) ? trim($_POST['Nome_do_produto']) : null;
        $tipo = isset($_POST['tipo']) ? trim($_POST['tipo']) : null;
        $preco = isset($_POST['preco']) ? filter_var($_POST['preco'], FILTER_VALIDATE_FLOAT) : null;

        // Validação dos campos obrigatórios
        if ($Nome_do_produto && $tipo && $preco !== false ){
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
                $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
            } else {
                $imagem = file_get_contents('img/imagemdefundo.jpg');
            }

            // Depois, insira no banco:
            $sql = "INSERT INTO produtos (imagem, Nome_do_produto, tipo,preco) VALUES (?, ?, ?, ?)";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param("bsssdi", $imagem, $Nome_do_produto,$tipo, $preco,);
            // Para 'b' (blob), use send_long_data:
            $stmt->send_long_data(0, $imagem);
            if ($stmt->execute()) {
                $_SESSION['message'] = 'Produto Salvo com Sucesso';
                $_SESSION['message_type'] = 'success';
                header("Location: adicionar-produtos.php");
                exit();
            } else {
                $_SESSION['message'] = 'Erro ao salvar produto';
                $_SESSION['message_type'] = 'danger';
                throw new Exception("Error executing query: " . $stmt->error);
            }
            $stmt->close();
        } else {
            throw new Exception("Todos os campos são obrigatórios e válidos.");
        }
    } else {
        throw new Exception("Invalid request method.");
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} finally {
    $conexao->close();
}
