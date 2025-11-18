<?php
require_once 'conexao.php';
session_start();

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'] ?? null;
        $email = $_POST['email'] ?? null;
        $senha = $_POST['senha'] ?? null;
        $confirma_senha = $_POST['confirma_senha'] ?? null;

        if ($nome && $email && $senha && $confirma_senha) {
            if ($senha !== $confirma_senha) {
                throw new Exception("As senhas não coincidem.");
            }

            $hashed_password = password_hash($senha, PASSWORD_DEFAULT);

            // Verificar se a coluna tipo_usuario existe
            $checkColumn = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'tipo_usuario'");
            $hasTipoUsuario = ($checkColumn && $checkColumn->num_rows > 0);
            
            // CORREÇÃO: Incluir o campo 'nome' no INSERT e tipo_usuario se existir
            if ($hasTipoUsuario) {
                $sql = "INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES (?, ?, ?, 'cliente')";
            } else {
                $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
            }
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sss", $nome, $email, $hashed_password);
                
                if ($stmt->execute()) {
                    $_SESSION['message'] = 'Cadastro realizado com sucesso!';
                    $_SESSION['message_type'] = 'success';
                    header("Location: login.php");
                    exit();
                } else {
                    throw new Exception("Erro ao cadastrar: " . $stmt->error);
                }
                $stmt->close();
            } else {
                throw new Exception("Erro ao preparar consulta: " . $conn->error); // CORREÇÃO: $conn
            }
        } else {
            throw new Exception("Preencha todos os campos.");
        }
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
} finally {
    $conn->close(); // CORREÇÃO: era $conexao, mas é $conn
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Maison D'epoque</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1>
    </div>

    <div class="form-container">
        <!-- CORREÇÃO: Adicionado method="POST" no formulário -->
        <form method="POST" class="login-form row g-3">
            <form method="POST" class="login-form row g-3"> <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif ?>
                <div class="col-12">
                    <p class="cadastro">Cadastro</p>
                </div>
                <div class="col-12">
                    <label for="inputName4" class="form-label">Nome</label>
                    <!-- CORREÇÃO: Adicionado name="nome" -->
                    <input type="text" name="nome" class="form-control" id="inputName4" placeholder="EX: Aghata Nunes" required>
                </div>
                <div class="col-12">
                    <label for="inputEmail4" class="form-label">E-mail</label>
                    <!-- CORREÇÃO: Adicionado name="email" -->
                    <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="seu@email.com" required>
                </div>
                <div class="col-12">
                    <label for="inputPassword4" class="form-label">Senha</label>
                    <!-- CORREÇÃO: Adicionado name="senha" -->
                    <input type="password" name="senha" class="form-control" id="inputPassword4" placeholder="******" required>
                </div>
                <div class="col-12">
                    <label for="inputPassword" class="form-label">Confirmar senha</label>
                    <!-- CORREÇÃO: Adicionado name="confirma_senha" -->
                    <input type="password" name="confirma_senha" class="form-control" id="inputPassword" placeholder="******" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                </div>
                <div class="col-12 forgot-password" id="link-cadastro">
                    <a href="login.php">Já tem conta? Faça login</a>
                </div>
            </form>
    </div>
</body>

</html>