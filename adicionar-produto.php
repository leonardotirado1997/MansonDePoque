<?php
session_start();

// VERIFICAÇÃO DE ADMIN - ADICIONAR NO INÍCIO
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: index.php");
    exit;
}

include_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maison D'epoque- Painel Admin</title>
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
    <h1 class="marca-name">Maison D'Epoque - Painel Admin</h1>
  </div>
  <nav class="nav-bar">
    <ul class="nav-list">
      <li><a href="index.php">Início</a></li>
      <li><a href="adicionar-produto.php">Produtos</a></li>
      <li class="dropdown">
        <button class="dropbtn">Categorias</button>
        <div class="dropdown-content">
          <a href="categoriacd.php">CD's</a>
          <a href="categoriasdisco.php">Discos</a>
          <a href="categoriasdvd.php">DVD's</a>
          <a href="categoriaboneca.php">Bonecas</a>
          <a href="categoriaoutros.php">Outros</a>
        </div>
      </li>
      <li class="dropdown">
        <button class="dropbtn"><?php echo $_SESSION['usuario_nome']; ?></button>
        <div class="dropdown-content">
          <a href="#">Perfil</a>
          <a href="carrinho-compras.php">Carrinho</a>
          <a href="logout.php">Sair</a>
        </div>
      </li>
      <li><a href="sobrenos.php">Sobre nós</a></li>
    </ul>
  </nav>
  
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
      <?= $_SESSION['message'] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
      </button>
    </div>
    <?php unset($_SESSION['message']); ?>
  <?php endif; ?>

  <div class="container mt-5">
    <div class="card-form p-4 shadow-sm rounded">
      <h3 class="mb-4">Adicionar Produto</h3>
      <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <!-- Seção de Imagem -->
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label">Imagem</label>
          <div class="col-sm-6 img-container">
            <img id="preview" src="img/imagemdefundo.jpg" alt="Prévia da imagem" class="product-image">
          </div>
        </div>

        <div class="row mb-3">
          <label class="col-sm-3 col-form-label">Selecionar imagem</label>
          <div class="col-sm-6">
            <input type="file" class="form-control" name="imagem" accept="image/*" onchange="previewImage(event)">
          </div>
        </div>

        <!-- Campos do formulário -->
        <div class="row mb-3">
          <label for="nomeproduto" class="col-sm-3 col-form-label">Nome do produto</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" placeholder="Ex: Boneca de porcelana Katherine's collection" required>
          </div>
        </div>
        <div class="row mb-3">
          <label for="tipo" class="col-sm-3 col-form-label">Tipo do Produto</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" id="tipo" name="tipo" placeholder="Ex: Discos" required>
          </div>
        </div>
        <div class="row mb-3">
          <label for="preco" class="col-sm-3 col-form-label">Preço</label>
          <div class="col-sm-9">
            <div class="input-group">
              <span class="input-group-text">R$</span>
              <input type="number" step="0.01" class="form-control" id="preco" name="preco" placeholder="0.00" required>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-sm-9 offset-sm-3">
            <button type="submit" class="btn btn-primary">Adicionar Produto</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="container" id="tabela-produto">
    <!-- Tabela de produtos -->
    <h3 class="mt-5">Produtos Disponíveis</h3>
    <?php
    // Verificar se a tabela existe
    $tableCheck = $conexao->query("SHOW TABLES LIKE 'produtos'");
    if ($tableCheck->num_rows == 0) {
      echo "<div class='alert alert-warning'>Nenhum produto disponível.</div>";
    } else {
      $query = "SELECT id, imagem, Nome_do_produto, tipo, preco FROM produtos";
      $result = $conexao->query($query);
      
      if ($result) {
        if ($result->num_rows > 0) {
          echo "<div class='alert alert-info'>Produtos encontrados: " . $result->num_rows . "</div>";
    ?>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Imagem</th>
                <th>Nome do produto</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><img src='imagem.php?id=<?= $row['id'] ?>' style='max-width:80px;max-height:80px;'></td>
                  <td><?php echo htmlspecialchars($row['Nome_do_produto']); ?></td>
                  <td><?php echo htmlspecialchars($row['tipo']); ?></td>
                  <td><?php echo "R$ " . number_format($row['preco'], 2, ',', '.'); ?></td>
                  <td>
                    <a href="editar_produto.php?id=<?= $row['id']; ?>" class="btn btn-secondary">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="excluir_produto.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
    <?php
        } else {
          echo "<div class='alert alert-warning'>Nenhum produto cadastrado.</div>";
        }
      } else {
        echo "<div class='alert alert-danger'>Erro na consulta: " . $conexao->error . "</div>";
      }
    }
    $conexao->close();
    ?>
  </div>

  <!-- Script para preview de imagem -->
  <script>
    function previewImage(event) {
      const preview = document.getElementById('preview');
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
      }
    }
  </script>

  <footer class="footer-custom">
    <!-- Footer mantido igual -->
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>
</body>
</html>