<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maison D'epoque</title>
  <link rel="stylesheet" href="css/dvd.css">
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
    rel="stylesheet">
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
    <p>DVDs</p>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\dvdaladim.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Alladin </h5>
        <p class="card-text">Clássico encantador da Disney cheio de magia e músicas inesquecíveis.
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$39,90</li>

      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdcoraline.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Coraline</h5>
        <p class="card-text">Animação cativante sobre coragem e mundos paralelos misteriosos.
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$34,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdcoringa.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Coringa </h5>
        <p class="card-text">Impactante e intenso, um retrato sombrio da origem de um dos maiores vilões.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$44,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/dvdcrepusculo.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Crepúsculo </h5>
        <p class="card-text">Romance entre vampiro e humana em uma história envolvente e sobrenatural.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$39,90</li>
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
      <img src="img/dvddamaevagabundo.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD A dama e vagabundo</h5>
        <p class="card-text">Encantadora história de amor entre cães de mundos diferentes. Pura ternura!</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$29,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdharrypotter.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Harry Potter</h5>
        <p class="card-text">Magia, amizade e coragem no clássico universo de Hogwarts e feitiços.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$49,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/dvdjurassicwirld.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Jurassic World</h5>
        <p class="card-text">Aventura épica com dinossauros incríveis e muita ação em cada cena.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$39,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdmeangirls.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Mean girls</h5>
        <p class="card-text">Comédia icônica sobre amizade, popularidade e autoconhecimento juvenil.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$34,90</li>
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
      <img src="img\dvdmonsterhigh.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Monster high 13wishes</h5>
        <p class="card-text">As monstrinhas vivem desejos, moda e magia neste divertido filme animado.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$29,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdnarnia.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Narnia</h5>
        <p class="card-text">Fantasia inesquecível com heróis, criaturas mágicas e batalhas épicas.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$92</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdtitanic.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Titanic</h5>
        <p class="card-text">História de amor e tragédia a bordo do navio mais famoso do mundo.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$44,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdwinx.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Winx</h5>
        <p class="card-text">As fadas vivem aventuras mágicas cheias de amizade, poder e brilho.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$29,90</li>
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
      <img src="img\dvdvelozes.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Velozes e furiosos 2</h5>
        <p class="card-text">Ação eletrizante nas ruas, carros tunados e muita adrenalina do início ao fim!</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$39,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdsherek2.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD Shrek 2</h5>
        <p class="card-text">O ogro mais amado volta em uma aventura hilária com Fiona e amigos. Imperdível!</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$34,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdbarbia.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Barbie</h5>
        <p class="card-text">Barbie vive amizade, música e magia em um reino cheio de brilho e encanto.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$29,90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\dvdmagicodeoz.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DVD O Mágico de Oz</h5>
        <p class="card-text">Amigos e um caminho de magia e coragem rumo à Cidade das Esmeraldas.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$39,90</li>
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