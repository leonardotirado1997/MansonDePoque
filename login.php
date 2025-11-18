<?php
session_start();
require_once 'conexao.php';

// Processar login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? null;
    $senha = $_POST['senha'] ?? null;

    if ($email && $senha) {
        try {
            // Verificar se a coluna tipo_usuario existe
            $checkColumn = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'tipo_usuario'");
            $hasTipoUsuario = ($checkColumn && $checkColumn->num_rows > 0);
            
            // MODIFICADO: Adicionado tipo_usuario na query (se existir)
            if ($hasTipoUsuario) {
                $sql = "SELECT id, nome, senha, tipo_usuario FROM usuarios WHERE email = ?";
            } else {
                $sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
            }
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $usuario = $result->fetch_assoc();

                    if (password_verify($senha, $usuario['senha'])) {
                        // Login bem-sucedido - MODIFICADO
                        $_SESSION['usuario_id'] = $usuario['id'];
                        $_SESSION['usuario_nome'] = $usuario['nome'];
                        // Se tipo_usuario não existir, definir como 'cliente' por padrão
                        $_SESSION['tipo_usuario'] = isset($usuario['tipo_usuario']) ? $usuario['tipo_usuario'] : 'cliente';
                        $_SESSION['logado'] = true;
                        
                        // REDIRECIONAMENTO INTELIGENTE - MODIFICADO
                        // Mensagem de sucesso só será exibida após redirecionamento
                        if ($_SESSION['tipo_usuario'] == 'admin') {
                            $_SESSION['message'] = 'Login realizado com sucesso!';
                            $_SESSION['message_type'] = 'success';
                            header("Location: adicionar-produto.php");
                        } else {
                            $_SESSION['message'] = 'Login realizado com sucesso!';
                            $_SESSION['message_type'] = 'success';
                            header("Location: index.php");
                        }
                        exit();
                    } else {
                        throw new Exception("Senha incorreta.");
                    }
                } else {
                    throw new Exception("E-mail não encontrado.");
                }
                $stmt->close();
            }
        } catch (Exception $e) {
            $_SESSION['message'] = $e->getMessage();
            $_SESSION['message_type'] = 'danger';
        }
    } else {
        $_SESSION['message'] = "Preencha todos os campos.";
        $_SESSION['message_type'] = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison D'epoque</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..…"
        rel=" stylesheet">
</head>

<body>
    <div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1> <!-- letreiro -->
    </div>

    <div class="form-container">

        <!-- FORMULÁRIO CORRIGIDO com method POST e names -->
        <form method="POST" class="login-form row g-3"> <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif ?>
            <div class="col-12">
                <p class="cadastro">Login</p>
            </div>
            <div class="col-12">
                <label for="inputEmail4" class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="@email.com" required>
            </div>
            <div class="col-12">
                <label for="inputPassword4" class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control" id="inputPassword4" placeholder="******" required>
            </div>
            <div class="col-12" style="color: #ffffff;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck">
                    <label class="form-check-label" for="gridCheck">
                        Lembrar de mim
                    </label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Entrar</button>
            </div>
            <div class="col-12" id="link-cadastro">
                <a href="cadastro.php">Não possui uma conta? Cadastre-se </b></a>
            </div>
        </form>
    </div>

    <script>
        // Timer hide alert message
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 5000); // Aumentei para 5 segundos para dar tempo de ler
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
// Fechar conexão
if (isset($conn)) {
    $conn->close();
}
?>