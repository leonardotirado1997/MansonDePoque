<?php
session_start();
require_once 'conexao.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

// Se for admin, redirecionar para painel admin
if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'admin') {
    header("Location: adicionar-produto.php");
    exit();
}

// Buscar informações do usuário
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT id, nome, email FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Maison D'Epoque</title>
    <link rel="stylesheet" href="css/style-pag-ini.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            background: #fff8ee;
        }
        .profile-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 40px;
            margin: 50px auto;
            max-width: 600px;
        }
        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .info-label {
            color: #5a341f;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-value {
            color: #333;
            font-size: 1.1em;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1>
    </div>
    
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="profile-card">
            <h2 class="mb-4 text-center" style="color: #79472e; font-family: 'Playfair Display', serif; font-weight: 700;">
                Meu Perfil
            </h2>
            
            <div class="info-box">
                <div class="info-label">Nome</div>
                <p class="info-value"><?php echo htmlspecialchars($usuario['nome']); ?></p>
            </div>
            
            <div class="info-box">
                <div class="info-label">E-mail</div>
                <p class="info-value"><?php echo htmlspecialchars($usuario['email']); ?></p>
            </div>
            
            <div class="d-flex gap-2 mt-4 justify-content-center flex-wrap">
                <a href="index.php" class="btn" style="background-color: #79472e; color: white; border-color: #79472e; padding: 10px 30px; min-width: 150px;">
                    <i class="fas fa-home"></i> Página Inicial
                </a>
                <a href="logout.php" class="btn btn-danger" style="padding: 10px 30px; min-width: 150px;">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>

