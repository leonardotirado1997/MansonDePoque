<?php
session_start();

// VERIFICAÇÃO DE ADMIN
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Mensagem padrão se não houver específica
$mensagem = $_SESSION['escolha_message'] ?? 'Operação concluída com sucesso! ';
$produto_id = $_SESSION['escolha_produto_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha - Maison D'Epoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .escolha-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            background: white;
            text-align: center;
        }
        .btn-escolha {
            margin: 10px;
            padding: 12px 25px;
            min-width: 180px;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #79472e, #5a341f); min-height: 100vh;">
    
    <div class="escolha-container">
        <h3 class="mb-4">✅ <?php echo $mensagem; ?></h3>
        <p class="mb-4">Onde deseja ir agora?</p>
        
        <div class="d-flex flex-column align-items-center">
            <a href="index.php<?php echo $produto_id ? '#produto-'.$produto_id : ''; ?>" 
               class="btn btn-primary btn-escolha">
                Ver na Loja
            </a>
            
            <a href="adicionar-produto.php" class="btn btn-secondary btn-escolha">
               Voltar ao Painel Admin
            </a>
        </div>
        
        <p class="mt-4 text-muted small">
            Esta página é exclusiva para administradores.
        </p>
    </div>

    <?php
    // Limpar dados da sessão após usar
    unset($_SESSION['escolha_message']);
    unset($_SESSION['escolha_produto_id']);
    ?>

</body>
</html>