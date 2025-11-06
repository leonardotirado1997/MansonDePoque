<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maison D'epoque</title>
  <link rel="stylesheet" href="css/cd.css">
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
    href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..…"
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
    <p>CD's</p>
  </div>
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\cdamywinehouse.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Amy Winehouse</h5>
        <p class="card-text">Soul intenso e voz marcante. Um CD icônico que emociona e inspira até hoje
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$89</li>

      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cddeftones.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Deftones</h5>
        <p class="card-text">Peso e emoção em harmonia. Rock alternativo com energia e estilo inconfundíveis.
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$85</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdabba.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Abba</h5>
        <p class="card-text">Sucesso mundial do pop disco. Álbum clássico com ritmo contagiante e nostalgia</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$79</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/cdlana.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title"> CD Lana Del Rey</h5>
        <p class="card-text">Glamour melancólico. Um som envolvente e cinematográfico.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$82</li>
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
      <img src="img/cdmychemicalromance.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD My Chemical Romance</h5>
        <p class="card-text">Emo e atitude.Clássico moderno que marcou toda uma geração de fãs.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$80</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdnirvana.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Nirvana</h5>
        <p class="card-text">O grunge em essência pura. Energia crua e letras que definiram os anos noventa.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img/cdpantera.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Pantera</h5>
        <p class="card-text">Metal poderoso e riffs marcantes. Um som pesado e intenso para colecionadores.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$88</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdparamore.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Paramore</h5>
        <p class="card-text">Pop punk vibrante e cheio de energia. Hits que marcaram toda uma geração jovem.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$78</li>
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
      <img src="img\cdpinkfloyd.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Pink Floyd</h5>
        <p class="card-text">Psicodelia e genialidade. Um clássico absoluto da história do rock mundial.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$95</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdradiohead.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD RadioHead</h5>
        <p class="card-text">Som alternativo. Uma jornada emocional e cheia de inovação</p>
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
      <img src="img\cdritalee.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Rita Lee</h5>
        <p class="card-text">Ícone do rock nacional. Criativa, irreverente e eternamente revolucionária.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$75</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdsade.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Sade</h5>
        <p class="card-text">Soul elegante e suave. Canções românticas com uma voz doce e inesquecível.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R87</li>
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
      <img src="img\cdslipknot.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD Slipknot</h5>
        <p class="card-text">Caos, energia e peso extremo. O metal moderno em sua forma mais brutal.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$90</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdthecure.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD The cure</h5>
        <p class="card-text">Romantismo sombrio e pós-punk. Um som eterno que marcou os anos oitenta.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$85</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdthesmiths.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD The Smiths</h5>
        <p class="card-text">Melancolia britânica e poesia. Um clássico atemporal do rock alternativo.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$84</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <a href="#" class="btn btn-outline-secondary">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
    <div class="card" style="width: 18rem;">
      <img src="img\cdtheweeknd.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">CD The Weeknd</h5>
        <p class="card-text">R&B moderno e envolvente. Produção impecável e estilo inconfundível.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$88</li>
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