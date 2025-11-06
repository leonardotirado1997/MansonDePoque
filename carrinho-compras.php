<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: carrinho-compras.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison D'epoque</title>
    <link rel="stylesheet" href="css/carrinho.css">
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
        rel=" stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap"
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
    <!-- Main Content -->
    <div class="cart-container">
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <h2 class="mb-4 playfair-uniquifier" style="color: #79472e;">Carrinho de Compras</h2>

                <div class="cart-item">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="cart-item-title">Furniture Set</h4>
                            <p class="cart-item-details">Set : Colour: Coffee</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="cart-item-price">$437</div>
                            <div class="quantity-selector">
                                <div class="quantity-btn">-</div>
                                <input type="text" class="quantity-input" value="1">
                                <div class="quantity-btn">+</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart-item">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="cart-item-title">Vintage Dining Set</h4>
                            <p class="cart-item-details">Set : Colour: Brown</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="cart-item-price">$945</div>
                            <div class="quantity-selector">
                                <div class="quantity-btn">-</div>
                                <input type="text" class="quantity-input" value="1">
                                <div class="quantity-btn">+</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart-item">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="cart-item-title">Studio Chair</h4>
                            <p class="cart-item-details">Set : Colour: Deep Green</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="cart-item-price">$597</div>
                            <div class="quantity-selector">
                                <div class="quantity-btn">-</div>
                                <input type="text" class="quantity-input" value="1">
                                <div class="quantity-btn">+</div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-outline-custom update-cart-btn"
                    style="background-color: #79472e; color: white;">Atualizar Carrinho</button>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <h3 class="playfair-uniquifier mb-4" style="color: #79472e;">Resumo do Pedido</h3>

                    <div class="voucher-section">
                        <input type="text" class="form-control voucher-input" placeholder="Cupom de desconto">
                        <button class="btn btn-outline-custom apply-voucher"
                            style="background-color: #79472e; color: white;">Aplicar</button>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$2.000 USD</span>
                    </div>

                    <div class="summary-row">
                        <span>Desconto (10%)</span>
                        <span class="text-danger">-1.000 USD</span>
                    </div>

                    <div class="summary-row">
                        <span>Taxa de entrega</span>
                        <span>$50.00 USD</span>
                    </div>

                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>$1.850 USD</span>
                    </div>

                    <div class="warranty-section">
                        <p><strong>Garantia Limitada de 90 Dias!</strong></p>
                        <p class="small">Defeito do fabricante</p>
                    </div>

                    <button class="btn btn-checkout" style="background-color: #79472e; color: white;">Finalizar
                        Compra</button>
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
    <script src="js/script-carrinho-laura.js"></script>
</body>

</html>