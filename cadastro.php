
<!--ja editado-->
<?php
require_once 'conexao.php';
session_start();

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'] ?? null;
        $senha = $_POST['senha'] ?? null;
        $confirma_senha = $_POST['confirma_senha'] ?? null;

        if ($email && $senha && $confirma_senha) {
            if ($senha !== $confirma_senha) {
                throw new Exception("As senhas não coincidem.");
            }

            $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (email, senha) VALUES (?, ?)";
            $stmt = $conexao->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("ss", $email, $hashed_password);
                if ($stmt->execute()) {
                    $_SESSION['message'] = 'Cadastro realizado com sucesso!';
                    $_SESSION['message_type'] = 'success';
                    header("Location: logar.php");
                    exit();
                } else {
                    throw new Exception("Erro ao cadastrar: " . $stmt->error);
                }
                $stmt->close();
            } else {
                throw new Exception("Erro ao preparar consulta: " . $conexao->error);
            }
        } else {
            throw new Exception("Preencha todos os campos.");
        }
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
} finally {
    $conexao->close();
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
        <form class="login-form row g-3">
                 <div class="col-12">
                <p class="cadastro">Cadastro</p>
            </div>
            <div class="col-12">
                <label for="inputEmail4" class="form-label">Nome</label>
                <input type="name" class="form-control" id="inputName4" placeholder="EX;Aghata Nunes">
            </div>
            <div class="col-12">
                <label for="inputPassword4" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="inputEmail4" placeholder="seu@email.com">
            </div>
            <div class="col-12">
                <label for="inputPassword4" class="form-label">Senha</label>
                <input type="password" class="form-control" id="inputPassword4" placeholder="******">
                </div>
                 <div class="col-12">
                <label for="inputPassword4" class="form-label">Confirmar senha</label>
                <input type="password" class="form-control" id="inputPassword" placeholder="******">
            </div>
            <div class="col-12">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Entrar</button>
            </div>
            <div class="col-12 forgot-password">
                <a href="#">Esqueceu sua senha?</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>