// Carrinho de Compras - Laura
document.addEventListener('DOMContentLoaded', function () {
    // Elementos do DOM
    const quantityBtns = document.querySelectorAll('.quantity-btn');
    const updateCartBtn = document.querySelector('.update-cart-btn');
    const applyVoucherBtn = document.querySelector('.apply-voucher');
    const checkoutBtn = document.querySelector('.btn-checkout');
    const subscribeBtn = document.querySelector('.subscribe-btn');
    const sendContactBtn = document.querySelector('.send-contact');

    // Preços dos produtos
    const productPrices = {
        'Furniture Set': 437,
        'Vintage Dining Set': 945,
        'Studio Chair': 597
    };

    // Função para atualizar quantidade
    function setupQuantityButtons() {
        quantityBtns.forEach(button => {
            button.addEventListener('click', function () {
                const input = this.parentElement.querySelector('.quantity-input');
                let value = parseInt(input.value);

                if (this.textContent === '+') {
                    value++;
                } else if (this.textContent === '-' && value > 1) {
                    value--;
                }

                input.value = value;
                updateCartTotal();
            });
        });
    }

    // Função para atualizar o total do carrinho
    function updateCartTotal() {
        let subtotal = 0;

        document.querySelectorAll('.cart-item').forEach(item => {
            const title = item.querySelector('.cart-item-title').textContent;
            const quantity = parseInt(item.querySelector('.quantity-input').value);
            const price = productPrices[title];

            subtotal += price * quantity;
        });

        // Atualizar subtotal no resumo
        document.querySelector('.summary-row:nth-child(2) span:last-child').textContent = `$${subtotal.toLocaleString()} USD`;

        // Calcular desconto (10%)
        const discount = subtotal * 0.1;
        document.querySelector('.summary-row:nth-child(3) span:last-child').textContent = `-$${discount.toLocaleString()} USD`;

        // Calcular total
        const deliveryFee = 50;
        const total = subtotal - discount + deliveryFee;
        document.querySelector('.summary-total span:last-child').textContent = `$${total.toLocaleString()} USD`;
    }

    // Função para aplicar cupom de desconto
    function setupVoucherButton() {
        applyVoucherBtn.addEventListener('click', function () {
            const voucherInput = document.querySelector('.voucher-input');
            const voucherCode = voucherInput.value.trim();

            if (voucherCode === 'DESCONTO10') {
                showMessage('Cupom aplicado com sucesso! 10% de desconto.', 'success');
                voucherInput.value = '';
            } else if (voucherCode === '') {
                showMessage('Por favor, insira um código de cupom.', 'error');
            } else {
                showMessage('Cupom inválido. Tente novamente.', 'error');
            }
        });
    }

    // Função para finalizar compra
    function setupCheckoutButton() {
        checkoutBtn.addEventListener('click', function () {
            const total = document.querySelector('.summary-total span:last-child').textContent;

            if (confirm(`Deseja finalizar a compra no valor de ${total}?`)) {
                showMessage('Compra finalizada com sucesso! Redirecionando...', 'success');

                // Simular redirecionamento
                setTimeout(() => {
                    alert('Obrigado pela sua compra!');
                }, 2000);
            }
        });
    }

    // Função para newsletter
    function setupNewsletterButton() {
        subscribeBtn.addEventListener('click', function () {
            const emailInput = document.querySelector('.newsletter-email');
            const email = emailInput.value.trim();

            if (validateEmail(email)) {
                showMessage('Inscrição realizada com sucesso!', 'success');
                emailInput.value = '';
            } else {
                showMessage('Por favor, insira um e-mail válido.', 'error');
            }
        });
    }

    // Função para contato
    function setupContactButton() {
        sendContactBtn.addEventListener('click', function () {
            const name = document.querySelector('.contact-name').value.trim();
            const email = document.querySelector('.contact-email').value.trim();
            const message = document.querySelector('.contact-message').value.trim();

            if (name && email && message) {
                if (validateEmail(email)) {
                    showMessage('Mensagem enviada com sucesso! Entraremos em contato em breve.', 'success');

                    // Limpar campos
                    document.querySelector('.contact-name').value = '';
                    document.querySelector('.contact-email').value = '';
                    document.querySelector('.contact-message').value = '';
                } else {
                    showMessage('Por favor, insira um e-mail válido.', 'error');
                }
            } else {
                showMessage('Por favor, preencha todos os campos.', 'error');
            }
        });
    }

    // Função para validar e-mail
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Função para mostrar mensagens
    function showMessage(message, type) {
        // Remover mensagens anteriores
        const existingMessages = document.querySelectorAll('.success-message');
        existingMessages.forEach(msg => msg.remove());

        // Criar nova mensagem
        const messageDiv = document.createElement('div');
        messageDiv.className = `success-message ${type === 'error' ? 'alert alert-danger' : 'alert alert-success'}`;
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';

        // Adicionar ao DOM
        document.body.appendChild(messageDiv);

        // Posicionar a mensagem
        messageDiv.style.position = 'fixed';
        messageDiv.style.top = '20px';
        messageDiv.style.right = '20px';
        messageDiv.style.zIndex = '1000';
        messageDiv.style.maxWidth = '300px';

        // Remover após 5 segundos
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    // Função para atualizar carrinho
    function setupUpdateCartButton() {
        updateCartBtn.addEventListener('click', function () {
            showMessage('Carrinho atualizado com sucesso!', 'success');
            updateCartTotal();
        });
    }

    // Inicializar todas as funcionalidades
    function init() {
        setupQuantityButtons();
        setupVoucherButton();
        setupCheckoutButton();
        setupNewsletterButton();
        setupContactButton();
        setupUpdateCartButton();
        updateCartTotal();

        console.log('Carrinho de Compras - Laura inicializado com sucesso!');
    }

    // Inicializar o script
    init();
});