<?php
$servername = "localhost:3306";
$username = "root";
$password = "root";
$dbname = "maison_depoque";
// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
$conn->set_charset("utf8"); // CORREÇÃO: era $conexao, mas a variável é $conn
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto - Maison D'Epoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&family=Raleway:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/descricao.css">
</head>

<body>
    <!-- Header -->
    <div class="logo">
        <h1 class="marca-name">Maison D'Epoque</h1>
    </div>
    <nav class="nav-bar">
        <ul class="nav-list">
            <li><a href="index.php">Iní.phpa></li>
            <li class="dropdown">
                <button class="dropbtn">Categorias</button>
                <div class="dropdown-content">
                    <a href="categoriacd.php>CD's</a>
                    <a href="categoriasdisco.php>Discos</a>
                    <a href="categoriasdvd.php>DVD's</a>
                    <a href="categoriaboneca.php>Bonecas</a>
                    <a href="categoriaoutros.php>Outros</a>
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
            <li><a href="sobrenos.php>Sobre nós</a></li>
        </ul>
    </nav>

    <!-- Product Section -->
    <div class="product-container">
        <div class="row g-0">
            <!-- Product Gallery -->
            <div class="col-md-6 product-gallery">
                <div class="main-image" data-image="img/descricao1.jpg">
                    <img src="img/descricao1.jpg" alt="Disco de vinil Terry Winter" id="main-product-image">
                </div>
                <div class="thumbnail-images">
                    <div class="thumbnail active" data-image="img/descricao2.jpg">
                        <img src="img/descricao2.jpg" alt="Capa do disco">
                    </div>
                    <div class="thumbnail" data-image="img/descricao3.jpg">
                        <img src="img/descricao3.jpg" alt="Contra capa do disco">
                    </div>
                    <div class="thumbnail" data-image="img/descricao4.jpg">
                        <img src="img/descricao4.jpg" alt="Frente do disco">
                    </div>
                    <div class="thumbnail" data-image="img/descricao1.jpg">
                        <img src="img/descricao1.jpg" alt="Disco de vinil Terry Winter">
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6 product-info">
                <h1 class="product-title playfair-uniquifier">Disco de Vinil Terry Winter</h1>
                <div class="product-price">R$ 89,90</div>

                <div class="product-description">
                    <p>Disco de vinil autêntico do artista Terry Winter, em excelente estado de conservação. Uma peça
                        rara para colecionadores e amantes de música clássica.</p>
                </div>

                <div class="product-features">
                    <h3 class="playfair-uniquifier">Características principais:</h3>
                    <ul>
                        <li>Edição limitada de 1978</li>
                        <li>Estado de conservação: Excelente</li>
                        <li>Inclui capa original</li>
                        <li>Gravação em alta fidelidade</li>
                        <li>Produção alemã de alta qualidade</li>
                    </ul>
                </div>

                <p>Este produto faz parte de nossa coleção vintage especial, cuidadosamente selecionada para verdadeiros
                    apreciadores de música.</p>
                <!-- CRIAR BANCO PARA CARRINHO AQUI  -->
                <button class="add-to-cart-btn" href="carrinho-compras.php>
                    <i class="fas fa-shopping-cart"></i> Adicionar ao Carrinho
                </button>
            </div>
        </div>
        <!-- CRIAR BANCO AQUI PARA CARRINHO -->

        <!-- Reviews Section -->
        <div class="reviews-section">
            <h2 class="section-title playfair-uniquifier">Avaliações</h2>

            <div class="review-item">
                <div class="review-header">
                    <span class="review-author">Carlos Mendes</span>
                    <span class="review-date">15/09/2024</span>
                </div>
                <div class="review-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="review-text">Produto de excelente qualidade! O disco chegou perfeitamente embalado e em estado
                    impecável. Superou minhas expectativas.</p>
            </div>

            <div class="review-item">
                <div class="review-header">
                    <span class="review-author">Ana Santos</span>
                    <span class="review-date">02/09/2024</span>
                </div>
                <div class="review-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <p class="review-text">Muito satisfeita com a compra. O som é cristalino e a capa está em ótimo estado.
                    Recomendo a todos os colecionadores.</p>
            </div>

            <div class="review-item">
                <div class="review-header">
                    <span class="review-author">Roberto Lima</span>
                    <span class="review-date">28/08/2024</span>
                </div>
                <div class="review-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="review-text">Simplesmente perfeito! A qualidade do vinil é impressionante e o atendimento foi
                    excelente. Com certeza voltarei a comprar.</p>
            </div>
        </div>

        <!-- Related Products -->
        <div class="related-products">
            <h2 class="section-title playfair-uniquifier">Produtos Relacionados</h2>

            <div class="related-products-grid">
                <div class="related-product">
                    <div class="related-product-image">
                        <img src="img/img-categ-disco15.jpg" alt="Disco de Jazz">
                    </div>
                    <div class="related-product-info">
                        <div class="related-product-title playfair-uniquifier">Disco de vinil Evanescence</div>
                        <div class="related-product-price">R$ 75,00</div>
                    </div>
                </div>

                <div class="related-product">
                    <div class="related-product-image">
                        <img src="img/img-categ-disco.jpg" alt="Disco Clássico">
                    </div>
                    <div class="related-product-info">
                        <div class="related-product-title playfair-uniquifier">Disco de vinil TV girl</div>
                        <div class="related-product-price">R$ 95,00</div>
                    </div>
                </div>

                <div class="related-product">
                    <div class="related-product-image">
                        <img src="img/img-categ-disco17.jpg" alt="Disco Rock">
                    </div>
                    <div class="related-product-info">
                        <div class="related-product-title playfair-uniquifier">Disco de vinil Michael Jackson</div>
                        <div class="related-product-price">R$ 82,00</div>
                    </div>
                </div>

                <div class="related-product">
                    <div class="related-product-image">
                        <img src="img/img-categ-disco16.jpg" alt="Disco Blues">
                    </div>
                    <div class="related-product-info">
                        <div class="related-product-title playfair-uniquifier">Disco de vinil AC<img
                                src="https://i.imgur.com/uezWJ0k.gif">DC</div>
                        <div class="related-product-price">R$ 78,00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-section">
                    <h5 class="footer-title playfair-uniquifier">Navegação</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Iní.phpa></li>
                        <li><a href="categoriacd.php>Categorias</a></li>
                        <li><a href="#">Descrição</a></li>
                        <li><a href="carrinho-compras.php>Minhas Compras</a></li>
                        <li><a href="sobrenos.php>Sobre nós</a></li>
                    </ul>
                </div>

                <div class="col-md-3 footer-section">
                    <h5 class="footer-title playfair-uniquifier">Saiba mais sobre nós</h5>
                    <h6 class="mt-3">Formas de pagamento</h6>
                    <div class="payment-methods">
                        <div class="d-flex flex-wrap">
                            <div class="payment-icon-elo"><img src="img/elo.png" alt=""
                                    style="width: 30px; ; margin: 10px; margin-left: -1px;"></div>
                            <div class="payment-icon-maestro"><img src="img/master.png" alt=""
                                    style="width: 30px; ; margin: 10px;">
                            </div>
                        </div>
                    </div>

                    <h6 class="mt-3">Meios de envio</h6>
                    <div class="d-flex flex-wrap">
                        <div class="shipping-icon-dhl"><img src="img/dhl.png"
                                style="width: 60px; margin: -1px; margin-top: -10px;" alt=""></div>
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
    <script src="js/script-descrição-laura.js"></script>
</body>

</html>