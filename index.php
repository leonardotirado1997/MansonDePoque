<?php
require_once 'conexao.php';
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maison D'epoque- Discos</title>
  <link rel="stylesheet" href="css\style-pag-ini.css">
  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;700;900&display=swap"
    rel="stylesheet">

</head>

<body>
  <div class="logo">
    <h1 class="marca-name">Maison D'Epoque</h1>
  </div>
  <?php include 'navbar.php'; ?>
  
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert" style="margin: 20px;">
      <?= $_SESSION['message'] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
  <?php endif; ?>
  
  <div class="search-container" style="margin-top: -10px;">
    <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="img\PROMOÇÕES.png" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="img\PROMOÇÕES (1).png" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="img\PROMOÇÕES (2).png" class="d-block w-100" alt="...">
        </div>
      </div>
    </div>
  </div>
  <div class="search-container">
    <form class="d-flex" role="search">
      <input class="form-control me-12" type="search" placeholder="Pesquisar" aria-label="Search" />
      <button class="btn btn-outline-light" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
  </div>
  <div class="produtos">
    <p>Produtos</p>
  </div>
  <?php
  // Buscar produtos do banco de dados
  $sql = "SELECT id, Nome_do_produto, tipo, preco, imagem FROM produtos ORDER BY created_at DESC";
  $result = $conn->query($sql);
  
  if ($result && $result->num_rows > 0):
    $produtos = [];
    while($row = $result->fetch_assoc()) {
      $produtos[] = $row;
    }
    
    // Dividir produtos em grupos de 4 para exibição
    $produtos_por_linha = 4;
    $total_produtos = count($produtos);
    
    for ($i = 0; $i < $total_produtos; $i += $produtos_por_linha):
      $grupo = array_slice($produtos, $i, $produtos_por_linha);
  ?>
  <div class="categorias">
    <?php foreach ($grupo as $produto): ?>
    <div class="card" style="width: 18rem;">
      <img src="imagem.php?id=<?php echo $produto['id']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['Nome_do_produto']); ?>" style="height: 200px; object-fit: cover;">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($produto['Nome_do_produto']); ?></h5>
        <p class="card-text"><?php echo htmlspecialchars($produto['tipo']); ?></p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <a href="descricao.php?id=<?php echo $produto['id']; ?>" class="btn btn-primary">Ver produto</a>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php 
    endfor;
  else:
  ?>
  <div class="alert alert-info" style="margin: 20px;">
    <p>Nenhum produto disponível no momento.</p>
  </div>
  <?php endif; ?>

  <footer class="footer-custom">
    <div class="container">
      <div class="row">
        <div class="col-md-3 footer-section">
          <h5 class="footer-title playfair-uniquifier">Navegação</h5>
          <ul class="footer-links">
            <li><a href="index.php">Início</a></li>
            <li><a href="categoriacd.php">Categorias</a></li>
            <li><a href="#">Descrição</a></li>
            <li><a href="carrinho-compras.php">Minhas Compras</a></li>
            <li><a href="sobrenos.php">Sobre nós</a></li>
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
  <script src="js/script.js"></script>
</body>

</html>