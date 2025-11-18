<?php
/**
 * Script para tornar um usuário admin
 * Execute este arquivo no navegador: http://localhost/seu-projeto/criar_admin.php
 * 
 * INSTRUÇÕES:
 * 1. Acesse este arquivo no navegador
 * 2. Informe o email do usuário que deseja tornar admin
 * 3. O usuário será atualizado para tipo 'admin'
 */

require_once 'conexao.php';
session_start();

$mensagem = '';
$tipo_mensagem = '';

// Processar requisição POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    if (!empty($email)) {
        try {
            // Verificar se a coluna tipo_usuario existe
            $checkColumn = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'tipo_usuario'");
            if ($checkColumn->num_rows == 0) {
                // Adicionar coluna se não existir
                $conn->query("ALTER TABLE usuarios ADD COLUMN tipo_usuario VARCHAR(20) DEFAULT 'cliente' AFTER senha");
            }
            
            // Verificar se o usuário existe
            $stmt = $conn->prepare("SELECT id, nome, email, tipo_usuario FROM usuarios WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $usuario = $result->fetch_assoc();
                
                // Atualizar para admin
                $updateStmt = $conn->prepare("UPDATE usuarios SET tipo_usuario = 'admin' WHERE email = ?");
                $updateStmt->bind_param("s", $email);
                
                if ($updateStmt->execute()) {
                    $mensagem = "Usuário '{$usuario['nome']}' ({$email}) foi definido como ADMIN com sucesso!";
                    $tipo_mensagem = 'success';
                } else {
                    $mensagem = "Erro ao atualizar usuário: " . $conn->error;
                    $tipo_mensagem = 'danger';
                }
                $updateStmt->close();
            } else {
                $mensagem = "Usuário com email '{$email}' não encontrado!";
                $tipo_mensagem = 'danger';
            }
            $stmt->close();
        } catch (Exception $e) {
            $mensagem = "Erro: " . $e->getMessage();
            $tipo_mensagem = 'danger';
        }
    } else {
        $mensagem = "Por favor, informe um email válido!";
        $tipo_mensagem = 'danger';
    }
}

// Buscar lista de usuários
$usuarios = [];
try {
    $result = $conn->query("SELECT id, nome, email, tipo_usuario FROM usuarios ORDER BY id");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
    }
} catch (Exception $e) {
    // Ignorar erro se a coluna não existir ainda
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Admin - Maison D'Epoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #79472e, #5a341f);
            min-height: 100vh;
            padding: 50px 20px;
        }
        .admin-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h2 class="mb-4">Tornar Usuário Admin</h2>
        
        <?php if ($mensagem): ?>
            <div class="alert alert-<?= $tipo_mensagem ?> alert-dismissible fade show" role="alert">
                <?= $mensagem ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="mb-4">
            <div class="mb-3">
                <label for="email" class="form-label"><strong>Email do usuário:</strong></label>
                <input type="email" class="form-control" id="email" name="email" 
                       placeholder="exemplo@email.com" required>
                <small class="form-text text-muted">Informe o email do usuário que deseja tornar admin</small>
            </div>
            <button type="submit" class="btn btn-primary">Tornar Admin</button>
            <a href="login.php" class="btn btn-secondary">Voltar para Login</a>
        </form>
        
        <hr>
        
        <h4 class="mb-3">Lista de Usuários</h4>
        <?php if (count($usuarios) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['nome']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge <?= ($user['tipo_usuario'] ?? 'cliente') == 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                        <?= ($user['tipo_usuario'] ?? 'cliente') == 'admin' ? 'ADMIN' : 'Cliente' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">Nenhum usuário cadastrado ainda.</p>
        <?php endif; ?>
        
        <div class="mt-4 p-3 bg-light rounded">
            <h5>ℹ️ Instruções:</h5>
            <ol>
                <li>Primeiro, certifique-se de que o usuário já está cadastrado no sistema</li>
                <li>Informe o <strong>email</strong> do usuário no campo acima</li>
                <li>Clique em "Tornar Admin"</li>
                <li>O usuário poderá fazer login normalmente e será redirecionado para o painel admin</li>
            </ol>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>

