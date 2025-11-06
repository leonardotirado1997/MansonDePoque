<!DOCTYPE html>
<html lang="pt-BR">
 <!---mudar para bonecas-->
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maison D'epoque</title>
  <link rel="stylesheet" href="css\boneca.css">
  <!-- BOOTSTRAP 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
 
<body>
  <div class="logo">
    <h1 class="marca-name">Maison D'Epoque</h1>
  </div>
  <nav class="nav-bar">
    <ul class="nav-list">
      <li><a href="index.php">Início</a></li>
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
        <button class="dropbtn">Seu Perfil</button>
        <div class="dropdown-content">
          <a href="#">Perfil</a>
          <a href="carrinho-compras.php">Minhas compras</a>
          <a href="index.php">Sair</a>
        </div>
      </li>
      <li><a href="sobrenos.php">Sobre nós</a></li>
    </ul>
  </nav>
 
 
  <div class="search-container">
    <form class="d-flex" role="search">
      <input class="form-control me-12" type="search" placeholder="Pesquisar" aria-label="Search" />
      <button class="btn btn-outline-light" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
  </div>
  <div class="produtos">
    <p> Bonecas</p>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\boneca1.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Isadora</h5>
        <p class="card-text">Encantadora boneca de porcelana com vestido rendado, traços delicados e toque vintage.
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$149</li>
 
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca2.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Beatrice</h5>
        <p class="card-text">Boneca de porcelana clássica, feita à mão, perfeita para colecionadores e amantes do retrô.
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$139</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca3.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Clarisse</h5>
        <p class="card-text">Linda boneca de porcelana com expressão serena e detalhes que remetem à elegância antiga.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$159</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/boneca4.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Rosalinda</h5>
        <p class="card-text">Peça rara e charmosa: boneca de porcelana com vestido floral e traços pintados à mão.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$129</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img/boneca5.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Eleanor</h5>
        <p class="card-text">Graciosa boneca de porcelana em traje vitoriano, ideal para enfeitar estantes ou vitrines.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$179</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca6.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Amélia</h5>
        <p class="card-text">Boneca de porcelana artesanal, com rosto delicado e vestido de época em tons suaves.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$139</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/boneca7.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Helena</h5>
        <p class="card-text">Antiga boneca de porcelana, expressão doce e vestido detalhado, perfeita para colecionar.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$159</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca8.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Violeta</h5>
        <p class="card-text">Delicada boneca de porcelana com penteado clássico e roupa de época costurada à mão.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$149</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\boneca9.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Cecília</h5>
        <p class="card-text">Elegante boneca de porcelana com rosto pintado e saia volumosa, puro charme nostálgico.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$169</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca10.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Margot</h5>
        <p class="card-text">Boneca de porcelana com detalhes em renda e cabelo cacheado, um verdadeiro encanto.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$189</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca11.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Bianca</h5>
        <p class="card-text">Boneca de porcelana com olhar sereno, ideal para coleções românticas e decorações retrô.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$129</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca12.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Aurora</h5>
        <p class="card-text">Peça colecionável: boneca de porcelana com laço branco e vestido bordado com detalhes.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$139</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\boneca13.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Dolores</h5>
        <p class="card-text">Boneca de porcelana vintage com sapatos delicados e penteado em cachos ruivos.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$149</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca14.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Celeste</h5>
        <p class="card-text">Boneca de porcelana feita à mão, traços finos e toque de nostalgia em cada detalhe.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$159</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca15.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Valentina</h5>
        <p class="card-text">Encanto atemporal: boneca de porcelana vestida com rendas e delicadeza artesanal.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$169</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\boneca16.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Boneca Florence</h5>
        <p class="card-text">Boneca de porcelana antiga, expressão realista e vestido rosa celeste em tecido fino.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$179</li>
      </ul>
   <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
  </div>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>

 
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
 
 
 