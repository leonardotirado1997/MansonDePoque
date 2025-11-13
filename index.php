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
          <a href="login.php">Perfil</a>
          <a href="carrinho-compras.php">Minhas compras</a>
          <a href="">Administrador</a>
          <a href="index.php">Sair</a>
        </div>
      </li>
      <li><a href="sobrenos.php">Sobre nós</a></li>
    </ul>
  </nav>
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
  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img\descricao1.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Disco Terry Winter</h5>
        <p class="card-text">Disco terry Winter com a capa inclusa, guarde um pedaço do passado com você.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$237,55</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <a href="descricao.php" class="btn btn-primary">Ver produto</a>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="1">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/binoculo.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Binóculo ópera</h5>
        <p class="card-text">Binóculo antigo de ópera, Coated Lens Japan. Usado, com marcas do tempo. 11x3cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$250,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="2">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/cameradigital.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Câmera digital filmadora</h5>
        <p class="card-text">Antiga filmadora digital Sony 3CCD, com marcas do tempo. Não funciona. Medidas: 35x11x15cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$310,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="3">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/Rádio Karaoke Jr.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Rádio Karaoke Jr</h5>
        <p class="card-text">Rádio cassete Motoradio Karaoke Jr. anos 90, raro, AM/FM bivolt. Falta microfone e alça. 15x27cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$125,32</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="4">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img/Máquina fotográfica.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Máquina fotográfica</h5>
        <p class="card-text">Câmera Minolta Disc-5 de 1983, japonesa e rara. Bateria vitalícia, não testada, sem garantia.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$195,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="5">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/Cantil whisky.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Cantil whisky</h5>
        <p class="card-text">03 cantis porta-whisky usados, com marcas do tempo. Couro e inox, tamanhos variados, 12x9cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$50,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="6">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/celular.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Celular Motorola</h5>
        <p class="card-text">Celular Motorola PT-550, primeiro vendido no Brasil nos anos 90. Raro "tijolão", não funciona, colecionável.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$150,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="7">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/cineprojet6or.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Cine projetor P 400</h5>
        <p class="card-text">Raro projetor Canon P400 (1968), com caixa e manual. Funcionando, peça rara! Medidas: 34x22x25cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$750,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="8">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img/maquina de costura.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Máquina costura</h5>
        <p class="card-text">Máquina de costura Vigorelli antiga, com ferrugem e desgastes. Não funciona, ideal para decoração vintage.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$182,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="9">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/ferro de passar.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Ferro de passar</h5>
        <p class="card-text">Antigo ferro de passar a brasa com cabo de madeira. Peça rústica e decorativa, cheia de história.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$249,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="10">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/Gaita de boca.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Gaita de boca</h5>
        <p class="card-text">Gaita de boca antiga Blues Band Hohner, internacional. Usada, com marcas do tempo. 10x3x3cm.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$130,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="11">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/telefone.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Telefone vintage preto</h5>
        <p class="card-text">Telefone antigo de disco preto, clássico dos anos 50. Peça decorativa rara e charmosa para colecionar.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$245,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="12">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="categorias">
    <div class="card" style="width: 18rem;">
      <img src="img/radio.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Rádio vintage</h5>
        <p class="card-text">Rádio CD player portátil Daewoo prateado e rosa, estilo retrô dos anos 2000. Lindo para colecionar.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$213,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="13">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/cata migalha.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Cata migalha</h5>
        <p class="card-text">Antiga cata-migalha em cobre com cabo de madeira. Peça charmosa, com marcas do tempo, decorativa.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$180,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="14">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/porta joias.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Porta jóias Português</h5>
        <p class="card-text">Antigo porta-joias português em alabastro com pintura floral dos anos 40. Raro, delicado e decorativo.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$186,22</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="15">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="img/castiçal.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Castiçal vidro azul</h5>
        <p class="card-text">Antigo castiçal Eberle anos 80, prata, folhas, suporte de vela em vidro azul cobalto, usado.</p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">R$80,00</li>
      </ul>
      <div class="card-body d-flex align-items-center">
        <button class="btn btn-primary">Ver produto</button>
        <form method="POST" action="adicionar_carrinho.php" style="display: inline;">
          <input type="hidden" name="produto_id" value="16">
          <input type="hidden" name="quantidade" value="1">
          <button type="submit" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i>
          </button>
        </form>
      </div>
    </div>
  </div>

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