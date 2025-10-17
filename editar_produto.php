<!--ja editado-->
<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexao.php';
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    echo "ID do produto não fornecido.";
    $_SESSION['message'] = 'ID do produto não fornecido.';
    $_SESSION['message_type'] = 'danger';
    header('Location: paginainicial.php');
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
        $_SESSION['message'] = 'Error preparing statement: ';
        $_SESSION['message_type'] = 'danger';
        header('Location: paginainicial.php');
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
    <<div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1>
        </div>
        <nav class="nav-bar">
            <ul class="nav-list">
                <li><a href="index.html">Início</a></li>
                <li><a href="#">Produtos</a></li>
                <li class="dropdown">
                    <button class="dropbtn">Categorias</button>
                    <div class="dropdown-content">
                        <a href="#">CD's</a>
                        <a href="#">Discos</a>
                        <a href="#">DVD's</a>
                        <a href="#">Roupas</a>
                        <a href="#">Outros</a>
                    </div>
                </li>
                <li class="dropdown">
                    <button class="dropbtn">Seu Perfil</button>
                    <div class="dropdown-content">
                        <a href="#">Perfil</a>
                        <a href="#">Carrinhos de compras</a>
                        <a href="#">Mensagens</a>
                    </div>
                </li>
                <li><a href="#">Sobre nós</a></li>
            </ul>
        </nav>
        <div class="card-form container mt-5 p-4 shadow-sm rounded">
            <h2>Editar Produto</h2>
            <form class="row g-3" action="update.php" method="POST" enctype="multipart/form-data">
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

                <div class="col-md-2 mb-3">
                    <label for="codigo" class="form-label">Nome do produto</label>
                    <input type="text" class="form-control" id="Nome_do_Produto" name="Nome_do_produto" value="<?php echo $produto['Nome_do_produto']; ?>" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <input type="text" class="form-control" id="tipo" name="tipo" value="<?php echo $produto['tipo']; ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="preco" class="form-label">Preço</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" step="0.01" class="form-control" id="preco" name="preco" value="<?php echo $produto['preco']; ?>" required>
                    </div>
                </div>
                <div class="col-12 mt-4 button-group">
                    <button id="salvar" type="submit" class="btn btn-primary">Salvar Alterações</button>
                    <a id="cancelar" href="paginainicial.php" class="btn btn-primary">Cancelar</a>
                </div>
            </form>
        </div>
</body>
</html>