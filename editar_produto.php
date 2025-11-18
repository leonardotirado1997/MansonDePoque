<?php
session_start();

// VERIFICAÇÃO DE ADMIN - CORRIGIDA
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'conexao.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
if (!$id) {
    $_SESSION['message'] = 'ID do produto não fornecido.';
    $_SESSION['message_type'] = 'danger';
    header('Location: adicionar-produto.php');
    exit();
}
try {
    $sql = "SELECT * FROM produtos WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            // Corrigir - variável $task sendo usada como $produto
            $produto = $result->fetch_assoc(); // Mudar nome da variável
        } else {
            echo "Produto não encontrado.";
            exit();
        }
        $stmt->close();
        } else {
            $_SESSION['message'] = 'Erro ao preparar statement: ' . $conexao->error;
            $_SESSION['message_type'] = 'danger';
            header('Location: adicionar-produto.php');
            exit();
        }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison D'epoque- Discos</title>
    <link rel="stylesheet" href="css/adic-prodc.css">
    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1>
    </div>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-5">
        <div class="card-form p-4 shadow-sm rounded">
            <h2>Editar Produto</h2>
            <form action="atualizar.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Imagem atual</label>
                    <div class="col-sm-6 img-container">
                        <img src="imagem.php?id=<?php echo $id; ?>" alt="Imagem do produto" class="product-image">
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Nova imagem</label>
                    <div class="col-sm-6">
                        <input type="file" class="form-control" name="imagem" accept="image/*">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="Nome_do_produto" class="col-sm-3 col-form-label">Nome do produto</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="Nome_do_produto" name="Nome_do_produto" value="<?php echo htmlspecialchars($produto['Nome_do_produto']); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="tipo" class="col-sm-3 col-form-label">Tipo do Produto</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="tipo" name="tipo" value="<?php echo htmlspecialchars($produto['tipo']); ?>" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <label for="preco" class="col-sm-3 col-form-label">Preço</label>
                    <div class="col-sm-9">
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" step="0.01" class="form-control" id="preco" name="preco" value="<?php echo $produto['preco']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-sm-9 offset-sm-3">
                        <button id="salvar" type="submit" class="btn btn-primary">Salvar Alterações</button>
                        <a id="cancelar" href="adicionar-produto.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
</body>
</html>