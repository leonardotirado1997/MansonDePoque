<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison D'epoque - Antiguidades</title>
    <link rel="stylesheet" href="css\sobrenos.css">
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
                    <a href="#">Perfil</a>
                    <a href="carrinho-compras.php">Minhas compras</a>
                    <a href="index.php">Sair</a>
                </div>
            </li>
            <li><a href="sobrenos.php">Sobre nós</a></li>
        </ul>
    </nav>

    <main class="container my-5">
        <section class="about-us-section p-4 p-md-5 rounded-3 text-center">
            <h1 class="display-4 playfair-uniquifier about-title mb-4" style="color: #5a321f;">Bem-vindo à Maison D'epoque</h1>
            <p class="lead raleway-uniquifier about-subtitle">Onde a <b>arte e a história</b> se encontram em peças
                únicas.</p>
            <hr class="my-4 divider-custom">

            <div class="row text-start mt-5">
                <div class="col-lg-6 mb-4">
                    <h2 class="playfair-uniquifier section-heading" style="color: #5a321f;">Nossa História</h2>
                    <p class="raleway-uniquifier">
                        Fundada em 2025, a Maison D'epoque nasceu do amor incondicional pela <b>beleza e pela
                            narrativa</b> que apenas uma peça antiga pode carregar. Em um mundo de produção em massa,
                        valorizamos a <b>autenticidade, o trabalho artesanal e a alma</b> de cada objeto. Somos mais do
                        que uma loja; somos um refúgio para colecionadores e entusiastas que buscam um pedaço tangível
                        da história para adornar o presente.
                    </p>
                    <p class="raleway-uniquifier">
                        Nosso nome, que significa "Casa de Época" em francês, reflete nossa curadoria cuidadosa, focada
                        em <b>mobiliário, objetos de arte e itens de decoração</b> que marcaram gerações e que merecem
                        ser apreciados em sua forma mais pura e elegante.
                    </p>
                </div>
                <div class="col-lg-6 mb-4">
                    <h2 class="playfair-uniquifier section-heading" style="color: #5a321f;">Nossa Missão</h2>
                    <ul class="list-unstyled mission-list">
                        <li><i></i> Oferecer uma curadoria de <b>antiguidades de alta qualidade</b>, desde peças raras a
                            itens de colecionador.</li>
                        <li><i></i> Promover a <b>apreciação pela arte e design clássicos</b>, inspirando a integração
                            do passado no décor moderno.</li>
                        <li><i></i> Garantir um <b>atendimento personalizado</b> e uma experiência de compra segura e
                            inesquecível.</li>
                    </ul>
                    <h2 class="playfair-uniquifier section-heading mt-4" style="color: #5a321f;">Qualidade e Cuidado</h2>
                    <p class="raleway-uniquifier">
                        Cada peça em nosso acervo é submetida a uma rigorosa avaliação de <b>autenticidade</b> e, quando
                        necessário, restauração minuciosa por especialistas. Acreditamos que o cuidado com o objeto é um
                        reflexo do nosso respeito pela sua história e pelo nosso cliente.
                    </p>
                </div>
            </div>

            <div class="mt-5 pt-3">
                <h3 class="playfair-uniquifier section-heading text-center" style="color: #5a321f;">Venha nos visitar!</h3>
                <p class="raleway-uniquifier text-center">
                    Explore nossa coleção e reviva a magia da história. Siga-nos nas redes sociais:
                </p>
                <div class="social-icons text-center mt-3">
                    <a href="#" class="social-icon-link"><i class="fab fa-instagram" style="color: #5a321f;"></i></a>
                    <a href="#" class="social-icon-link"><i class="fab fa-facebook-f" style="color: #5a321f;"></i></a>
                    <a href="#" class="social-icon-link"><i class="fab fa-twitter" style="color: #5a321f;"></i></a>
                </div>
            </div>
        </section>
    </main>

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