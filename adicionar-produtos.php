<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit();
}
require_once 'conexao.php'; // MOVER para depois da verificação de sessão

// TESTE: Verificar se a conexão está funcionando
if ($conexao->connect_error) {
  die("Erro de conexão: " . $conexao->connect_error);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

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
            <img id="preview" src="img\imagemdefundo.jpg" alt="Prévia da imagem" class="product-image">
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
          <label for="codigo" class="col-sm-3 col-form-label">Nome do produto</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" placeholder="Ex:Boneca de porcelana Katherine's collection" required>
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
        <div class="row mt-6">
          <div class="col-sm-12 offset-sm-3">
            <button type="submit" class="btn btn-primary">Adicionar Produto</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="container" id="tabela-produto">
    <!-- Tabela de produtos -->
    <h3 class="mt-5">Produtos disponivéis</h3>
    <?php //Verificar se a tabela existe
    $tableCheck = $conexao->query("SHOW TABLES LIKE 'produtos'");
    if ($tableCheck->num_rows == 0) {
      echo "<p>Nenhum produto disponível.</p>";
    } else {
      $query = "SELECT id,imagem,Nome_do_produto,tipo,preco FROM produtos";
      $result = $conexao->query($query);
       echo "<div class='alert alert-info'>Produtos encontrados: " . $result->num_rows . "</div>";
        if($result) {
          if($result->num_rows > 0) {    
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
                    <a href="excluir_produto.php?id=<?= $row['id']; ?>" class="btn btn-danger">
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
  
  <footer class="footer-custom">
    <div class="container">
      <div class="row">
        <div class="col-md-3 footer-section">
          <h5 class="footer-title playfair-uniquifier">Navegação</h5>
          <ul class="footer-links">
            <li><a href="#">Início</a></li>
            <li><a href="#">Produtos</a></li>
            <li><a href="#">Categorias</a></li>
            <li><a href="#">Descrição</a></li>
            <li><a href="#">Carrinho de Compras</a></li>
            <li><a href="#">Sobre nós</a></li>
          </ul>
        </div>

        <div class="col-md-3 footer-section">
          <h5 class="footer-title playfair-uniquifier">Saiba mais sobre nós</h5>
          <h6 class="mt-3">Formas de pagamento</h6>
          <div class="payment-methods">
            <div class="d-flex flex-wrap">
              <div class="payment-icon-elo"><img src="img/elo.png" alt=""
                  style="width: 30px; ; margin: 10px; margin-left: -1px;"></div>
              <div class="payment-icon-maestro"><img src="img/master.png" alt="" style="width: 30px; ; margin: 10px;">
              </div>
            </div>
          </div>

          <h6 class="mt-3">Meios de envio</h6>
          <div class="d-flex flex-wrap">
            <div class="shipping-icon-dhl"><img src="img/dhl.png" style="width: 60px; margin: -1px; margin-top: -10px;"
                alt=""></div>
          </div>
        </div>

        <div class="col-md-3 footer-section">
          <h5 class="footer-title playfair-uniquifier">Dúvidas</h5>
          <ul class="footer-links">
            <li><a href="#">Perguntas Frequentes</a></li>
            <li><a href="#">Frete e entrega</a></li>
            <li><a href="#">Trocas e devoluções</a></li>
          </ul>
        </div>

        <div class="col-md-3 footer-section">
          <h5 class="footer-title playfair-uniquifier">Contato</h5>
          <div class="mb-3">
          </div>
          <button class="btn btn-outline-light subscribe-btn">sac@maiisondepoque.com.br</button>

          <h5 class="footer-title playfair-uniquifier mt-4">Entre em contato conosco</h5>
          <div class="mb-3">
            <input type="text" class="form-control mb-2 contact-name" placeholder="Nome">
            <input type="email" class="form-control mb-2 contact-email" placeholder="E-mail">
            <textarea class="form-control contact-message" rows="3" placeholder="Mensagem"></textarea>
          </div>
          <button class="btn btn-outline-light send-contact">Enviar</button>
        </div>
      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <div class="row">
          <div class="col-12">
            <p>&copy; 2025 MAISON D'EPOQUE. Todos os direitos reservados.</p>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>
</body>
</html>
<?php
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
  $nome_arquivo = basename($_FILES['imagem']['name']);
  $caminho = 'img/' . $nome_arquivo;
  move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho);
} else {
  $caminho = 'img/Image (41).jpg';
}
?>

<?php
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
  $imagem = file_get_contents($_FILES['imagem']['tmp_name']);
} else {
  $imagem = file_get_contents('img/Image (41).jpg');
}
?>